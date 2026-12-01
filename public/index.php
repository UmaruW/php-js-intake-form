<?php
declare(strict_types=1);
require __DIR__ . '/../src/bootstrap.php';
$token = csrf_token();
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?= htmlspecialchars($token, ENT_QUOTES) ?>">
  <title>Beneficiary intake (sample)</title>
  <style>
    body { font-family: system-ui, sans-serif; max-width: 34rem; margin: 2rem auto; padding: 0 1rem; }
    label { display: block; margin-top: 1rem; font-weight: 600; }
    input, select { width: 100%; padding: .5rem; margin-top: .25rem; box-sizing: border-box; }
    .error { color: #b00020; font-size: .9rem; min-height: 1.1rem; }
    .notice { padding: .75rem; margin-top: 1rem; border: 1px solid #999; border-radius: 4px; }
    button { margin-top: 1.25rem; padding: .6rem 1.2rem; }
  </style>
</head>
<body>
  <h1>Beneficiary intake</h1>
  <p>Sample form with synthetic data only. Front-end checks give quick feedback; the server validates again.</p>
  <form id="intake" novalidate>
    <label for="first_name">First name</label>
    <input id="first_name" name="first_name" autocomplete="off">
    <div class="error" data-for="first_name"></div>

    <label for="last_name">Last name</label>
    <input id="last_name" name="last_name" autocomplete="off">
    <div class="error" data-for="last_name"></div>

    <label for="sex">Sex</label>
    <select id="sex" name="sex"><option value="">Choose…</option><option value="F">F</option><option value="M">M</option></select>
    <div class="error" data-for="sex"></div>

    <label for="date_of_birth">Date of birth</label>
    <input id="date_of_birth" name="date_of_birth" type="date">
    <div class="error" data-for="date_of_birth"></div>

    <label for="phone">Phone (optional)</label>
    <input id="phone" name="phone" inputmode="tel" placeholder="0772 123 456">
    <div class="error" data-for="phone"></div>

    <label for="community">Community (optional)</label>
    <input id="community" name="community">
    <div class="error" data-for="community"></div>

    <div id="notice" class="notice" role="status" aria-live="polite" hidden></div>
    <button type="submit">Save</button>
  </form>
  <script src="app.js"></script>
</body>
</html>
