// Front-end checks mirror src/Validator.php for fast feedback. The server remains the authority.
(() => {
  const form = document.getElementById('intake');
  const notice = document.getElementById('notice');
  const csrf = document.querySelector('meta[name="csrf-token"]').content;
  let confirmDuplicate = false;

  const nameRe = /^[\p{L}][\p{L} '\-]*$/u;
  const phoneRe = /^(?:\+?256|0)?(7\d{8})$/;

  function rules(v) {
    const e = {};
    for (const f of ['first_name', 'last_name']) {
      const s = v[f].trim().replace(/\s+/g, ' ');
      if (!s || s.length > 60) e[f] = 'Required, up to 60 characters.';
      else if (!nameRe.test(s)) e[f] = 'Letters, spaces, hyphens and apostrophes only.';
    }
    if (!['F', 'M'].includes(v.sex)) e.sex = 'Choose F or M.';
    if (!/^\d{4}-\d{2}-\d{2}$/.test(v.date_of_birth) || Number.isNaN(Date.parse(v.date_of_birth))) {
      e.date_of_birth = 'Use a real date in YYYY-MM-DD format.';
    } else if (new Date(v.date_of_birth) > new Date()) {
      e.date_of_birth = 'Date of birth cannot be in the future.';
    }
    const phone = v.phone.replace(/[\s\-().]/g, '');
    if (phone && !phoneRe.test(phone)) e.phone = 'Enter a Ugandan mobile number, e.g. 0772 123 456.';
    return e;
  }

  const values = () => Object.fromEntries(new FormData(form).entries());

  function showErrors(errors) {
    form.querySelectorAll('.error').forEach(el => { el.textContent = errors[el.dataset.for] || ''; });
  }

  function say(message) { notice.textContent = message; notice.hidden = !message; }

  async function checkDuplicate() {
    const v = values();
    const e = rules(v);
    if (e.first_name || e.last_name || e.date_of_birth) return;
    const q = new URLSearchParams({ first_name: v.first_name, last_name: v.last_name, date_of_birth: v.date_of_birth });
    try {
      const res = await fetch('api/check_duplicate.php?' + q);
      const data = await res.json();
      if (res.ok && data.possible_duplicates > 0) {
        say('A person with this name and date of birth is already on file. Check before saving.');
      } else { say(''); confirmDuplicate = false; }
    } catch { /* offline: server-side check still runs on save */ }
  }

  ['first_name', 'last_name', 'date_of_birth'].forEach(id =>
    document.getElementById(id).addEventListener('blur', checkDuplicate));

  form.addEventListener('submit', async (ev) => {
    ev.preventDefault();
    const v = values();
    const errors = rules(v);
    showErrors(errors);
    if (Object.keys(errors).length) return;

    const res = await fetch('api/submit.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf },
      body: JSON.stringify({ ...v, confirm_duplicate: confirmDuplicate }),
    });
    const data = await res.json();

    if (res.status === 201) { form.reset(); confirmDuplicate = false; say('Saved. Record ' + data.person_id + '.'); }
    else if (res.status === 409) { confirmDuplicate = true; say(data.error + ' Press Save again to confirm.'); }
    else if (res.status === 422) { showErrors(data.errors || {}); say(data.error); }
    else { say(data.error || 'Something went wrong.'); }
  });
})();
