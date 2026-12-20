<?php
/*File: api/new_user.php
 * Purpose: GET returns the New User form. POST validates and saves a user. Admin only access.
 */
require_once "../includes/auth.php";
require_once "../includes/db.php";
header('Content-Type: application/json');

if (getUserID() == -1) {
    echo json_encode(["success" => false, "html" => ""]);
    exit;
}
if (!isAdmin()) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        http_response_code(403);
        echo json_encode(["success" => false, "message" => "Only administrators can add users."]);
    } else {
        echo json_encode(["success" => true, "html" => '<div id="users-header"><h1>New User</h1></div><p class="form-message error">Only administrators can add users.</p>']);
    }
    exit;
}

/* ---------- POST: validate + save ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = clean($_POST['firstname'] ?? '');
    $last  = clean($_POST['lastname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $role  = $_POST['role'] ?? '';

    $errors = [];
    if (!preg_match("/^[\p{L}][\p{L} .'-]{0,99}$/u", $first)) $errors['firstname'] = 'Enter a valid first name.';
    if (!preg_match("/^[\p{L}][\p{L} .'-]{0,99}$/u", $last))  $errors['lastname']  = 'Enter a valid last name.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) $errors['email'] = 'Enter a valid email address.';
    if (!in_array($role, ['Admin', 'Member'], true)) $errors['role'] = 'Role must be Admin or Member.';
    // at least 8 characters, one number, one letter and one capital letter
    if (!preg_match('/^(?=.*\d)(?=.*[A-Za-z])(?=.*[A-Z]).{8,}$/', $pass)) {
        $errors['password'] = 'Password must be 8+ characters with at least one number, one letter and one capital letter.';
    }
    if (!isset($errors['email'])) {
        $chk = $pdo->prepare('SELECT 1 FROM Users WHERE email = :email');
        $chk->execute([':email' => $email]);
        if ($chk->fetch()) $errors['email'] = 'A user with that email already exists.';
    }

    if ($errors) {
        http_response_code(422);
        echo json_encode(["success" => false, "message" => "Please fix the highlighted fields.", "errors" => $errors]);
        exit;
    }

    $ins = $pdo->prepare('INSERT INTO Users (firstname, lastname, password, email, role) VALUES (:f, :l, :p, :e, :r)');
    $ins->execute([':f' => $first, ':l' => $last, ':p' => password_hash($pass, PASSWORD_DEFAULT), ':e' => $email, ':r' => $role]);
    echo json_encode(["success" => true, "message" => "User added successfully."]);
    exit;
}

/* ---------- GET: the form ---------- */
$html = <<<HTML
<div id="users-header"><h1>New User</h1></div>
<div id="new-user-container">
    <div id="new-user-message" class="form-message" hidden></div>
    <form id="new-user-form" action="api/new_users.php" method="post" onsubmit="onSubmit_NewUser(event)" novalidate>
        <div class="form-grid">
            <label>First Name<input type="text" name="firstname" placeholder="Jane" required><span class="field-error"></span></label>
            <label>Last Name<input type="text" name="lastname" placeholder="Doe" required><span class="field-error"></span></label>
            <label>Email<input type="email" name="email" placeholder="something@example.com" required><span class="field-error"></span></label>
            <label>Password<input type="password" name="password" required><span class="field-error"></span></label>
            <label>Role
                <select name="role"><option value="Member">Member</option><option value="Admin">Admin</option></select>
                <span class="field-error"></span>
            </label>
        </div>
        <div class="form-actions"><button type="submit">Save</button></div>
    </form>
</div>
HTML;
echo json_encode(["success" => true, "html" => $html]);
