<?php
/*File: api/users.php
 * Purpose: Returns the HTML table of all users. Admin only (require_admin)
*/
require_once "../includes/auth.php";
require_once "../includes/db.php";
header('Content-Type: application/json');

$response = ["success" => false, "html" => ""];

// Not logged in -> success stays false, so loadPage() sends the user back to the login view.
if (getUserID() == -1) {
    echo json_encode($response);
    exit;
}

$response["success"] = true;

// Logged in but not an Admin -> show a message instead of the list.
if (!isAdmin()) {
    $response["html"] = '<div id="users-header"><h1>Users</h1></div><p class="form-message error">Only administrators can view the list of users.</p>';
    echo json_encode($response);
    exit;
}

$stmt = $pdo->prepare('SELECT firstname, lastname, email, role, created_at FROM Users ORDER BY created_at, id');
$stmt->execute();
$rows = "";
foreach ($stmt->fetchAll() as $u) {
    $rows .= sprintf(
        '<tr><td><strong>%s %s</strong></td><td>%s</td><td>%s</td><td>%s</td></tr>',
        e($u["firstname"]), e($u["lastname"]), e($u["email"]), e($u["role"]),
        e(date("F j, Y \a\\t g:ia", strtotime($u["created_at"])))
    );
}

$response["html"] = <<<HTML
<div id="users-header">
    <h1>Users</h1>
    <button id="users-add" onclick="loadPage('new_users.php')">Add User</button>
</div>
<div id="users-table-container">
    <table id="users-table">
        <tr><th>Name</th><th>Email</th><th>Role</th><th>Created</th></tr>
        $rows
    </table>
</div>
HTML;

echo json_encode($response);
