<?php
/*File: api/add_note.php
*Purpose: Allows user to save a note on a contact.s*/


require_once "../includes/auth.php";
require_once "../includes/db.php";
header('Content-Type: application/json');

if (getUserID()== -1||$_SERVER['REQUEST_METHOD']!=='POST') {
    echo json_encode(["success"=> false, "message"=> "Please log in."]);
    exit;}

$contactId = filter_var($_POST['contact_id'] ?? '', FILTER_VALIDATE_INT);
$comment   = clean($_POST['comment'] ?? '');

if ($contactId === false) {
    echo json_encode(["success" => false, "message" => "Invalid contact."]);
    exit;
}

if ($comment === '') {
    echo json_encode(["success" => false, "message" => "You cannot submit an empty note. Please try again."]);
    exit;
}

$chk = $pdo->prepare('SELECT 1 FROM Contacts WHERE id = :id');
$chk->execute([':id' => $contactId]);
if (!$chk->fetch()) {
    echo json_encode(["success" => false, "message" => "Contact not found."]);
    exit;}

$ins = $pdo->prepare('INSERT INTO Notes (contact_id, comment, created_by, created_at) VALUES (:c, :m, :u, NOW())');
$ins->execute([':c' => $contactId, ':m' => $comment, ':u' => getUserID()]);
$pdo->prepare('UPDATE Contacts SET updated_at = NOW() WHERE id = :id')->execute([':id' => $contactId]);

echo json_encode(["success" => true, "message" => "Note added."]);
