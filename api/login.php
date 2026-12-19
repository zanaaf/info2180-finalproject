<?php
/*File: api/login.php
 * Purpose: Checks email and password, starts the session on success.
*/

require '../includes/db.php';
require_once '../includes/auth.php';
header('Content-Type: application/json');

$email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$password = $_POST['password'] ?? '';

if (!$email || $password === '') {
    echo json_encode(['success' => false, 'message' => 'Enter a valid email and password.']);
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM Users WHERE email = :email');
$stmt->bindParam(":email", $email, PDO::PARAM_STR);
$stmt->execute();
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['name'] = $user['firstname'] . ' ' . $user['lastname'];
    $_SESSION['role'] = $user['role'];
    echo json_encode(['success' => true, 'role' => $user['role']]);
} else {
    include "logout.php";
    echo json_encode(['success' => false, 'message' => 'Incorrect email or password.']);
}