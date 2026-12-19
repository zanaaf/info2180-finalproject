<?php
/*File: api/logout.php
 * Purpose: Destroys the session. JS then shows the login screen.
 */
require '../includes/auth.php';
$_SESSION = [];
session_destroy();
header('Content-Type: application/json');
echo json_encode(['success' => true]);