<?php
/*File: index.php
 * Purpose: The only full page in the app. Holds the login view and the app layout. JS swaps content into #main.
 * Loads css/style.css and js/app.js.
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dolphin CRM</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="topbar">Dolphin CRM</header>
  <section id="login-view" hidden>
    <form id="login-form" class="login-box" action="api/login.php" data-ajax novalidate>
      <h1>Login</h1>
      <div class="message"></div>
      <input type="email" name="email" placeholder="Email address" required>
      <input type="password" name="password" placeholder="Password" required>
      <button class="btn" type="submit">Login</button>
      <p class="copy">Copyright © 2026 Dolphin CRM</p>
    </form>
  </section>
  <section id="app-view" class="layout" hidden>
    <nav class="sidebar">
      <a href="#" data-page="dashboard.php">Home</a>
      <a href="#" data-page="new_contact.php">New Contact</a>
      <a href="#" data-page="users.php" id="users-link">Users</a>
      <hr>
      <a href="#" id="logout">Logout</a>
    </nav>
    <main id="main"></main>
  </section>
  <script src="js/app.js"></script>
</body>
</html>