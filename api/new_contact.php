<?php
/*File: api/new_contact.php
 * Purpose: GET returns the New Contact form.
 *          POST validates and saves contact info.
 */
$pdo = new PDO("mysql:host=localhost; dbname=dolphin_crm;charset=utf8", "admin", "password123");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $pdo->query("SELECT id, firstname, lastname FROM Users ORDER BY firstname ASC, lastname ASC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
    <h1>New Contact</h1>
    <form>
        <label for= "title" name= "title">Title</label>
        <select id= "title">
            <option value= "Mr">Mr</option>
            <option value= "Ms">Ms</option>
            <option value= "Mrs">Mrs</option>
        </select>

        <label for= "first-name">First Name</label>
        <input type= "text" id= "first-name" name= "first-name" placeholder= "Jane">

        <label for= "last-name">Last Name</label>
        <input type= "text" id= "last-name" name= "last-name" placeholder= "Doe">

        <label for= "email">Email</label>
        <input type= "email" id= "email" name= "email" placeholder= "something@example.com">

        <label for= "telephone">Telephone</label>
        <input type= "text" inputmode= "numeric" id= "telephone" name= "telephone">

        <label for= "company">Company</label>
        <input type= "text" id= "company" name= "company">

        <label for= "type">Type</label>
        <select id= "type" name= "type">
            <option value= "Sales Lead">Sales Lead</option>
            <option value= "Support">Support</option>
        </select>

        <label for= "assign">Assigned To</label>
        <select id= "assign" name= "assign">
            <?php foreach ($users as $user): ?>
                <option value="<?= htmlspecialchars($user['id']) ?>">
                    <?= htmlspecialchars($user['firstname'] . ' ' . $user['lastname']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button id= "contact-button">Save</button>
    </form>
</body>
</html>