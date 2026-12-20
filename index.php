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
  <link rel="icon" href="images/website-logo.png"></icon>
  <link rel="stylesheet" href="css/style.css">

  <script src="https://code.jquery.com/jquery-3.6.1.min.js"></script>
  <script src="js/app.js" type="text/javascript"></script>
</head>
<body>
    <header id="website-header">
        <img src="images/website-logo.png" alt="Company Dolphin Logo"/>
        <h1>Dolphin CRM</h1>
    </header>

    <section id="navigation-container" hidden>
        <nav id="navigation-sidebar">
            <a href="#" onclick="loadPage('dashboard.php')" data-page="dashboard.php">Home</a>
            <a href="#" onclick="loadPage('new_contact.php')" data-page="new_contact.php">New Contact</a>
            <a href="#" onclick="loadPage('users.php')" data-page="users.php" id="users-link">Users</a>
            <hr>
            <a href="#" onclick="onClick_Logout(event)" id="logout">Logout</a>
        </nav>
    </section>

    <main id="main">
        <section id="login-view">
            <form id="login-form" class="login-box" action="api/login.php" method="post" onsubmit="onSubmit_Login(event)" data-ajax novalidate>
                <h1>Login</h1>
                <div id="login-message"></div>
                <input type="email" name="email" placeholder="Email address" required>
                <input type="password" name="password" placeholder="Password" required>
                <button class="btn" type="submit">Login</button>
            </form>

            <footer>
                <p>Copyright &copy; 2026 Dolphin CRM</p>
            </footer>
        </section>

        <section id="app-view">
        </section>
    </main>

</body>
</html>