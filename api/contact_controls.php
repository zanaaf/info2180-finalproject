<?php
/*File: api/contact_controls.php
 * Purpose: Handles the buttons on the contact page.
*/

require_once "../includes/auth.php";
require_once "../includes/db.php";

$userID = getUserID();
if ($userID == -1 || !isset($_POST["action"])){
    exit;
}

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

switch ($_POST["action"]) {
    case "assign":
        $stmt= $pdo->prepare("UPDATE contacts SET contacts.assigned_to = :userID WHERE contacts.id = :id");
        $stmt->bindParam(":userID", $userID, PDO::PARAM_INT);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
    break;

    case "switch-role":
        $stmt = $pdo->prepare("SELECT type FROM contacts WHERE contacts.id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();

        $type = strtolower($stmt->fetch()["type"] ?? "") == "support" ? "Sales Lead" : "Support";

        $stmt= $pdo->prepare("UPDATE contacts SET contacts.type = :type WHERE contacts.id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->bindParam(":type", $type, PDO::PARAM_STR);
        $stmt->execute();
    break;
}