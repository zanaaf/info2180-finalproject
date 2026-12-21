<?php
/*File: api/contact.php
Purpose: Returns the full contact details of a contact when a contact is selected.*/

require_once "../includes/auth.php";
require_once "../includes/db.php";
header('Content-Type: application/json');

if (getUserID() == -1){
    echo json_encode(["success" => false, "html" => ""]);
    exit;
}

$id= filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

$stmt= $pdo->prepare("SELECT c.*, CONCAT(a.firstname, ' ', a.lastname) AS assigned_name, CONCAT(b.firstname, ' ', b.lastname) AS creator_name
                       FROM Contacts c LEFT JOIN Users a ON a.id = c.assigned_to LEFT JOIN Users b ON b.id = c.created_by WHERE c.id = :id");

$stmt->execute([':id' => $id]);
$c= $stmt->fetch();

if(!$c) {
    echo json_encode(["success"=> true, "html" =>'<p class="form-message error">Contact not found.</p>']);
    exit;
}

$stmt= $pdo->prepare("SELECT n.comment, n.created_at, CONCAT(u.firstname, ' ', u.lastname) AS author FROM Notes n LEFT JOIN Users u 
                    ON u.id = n.created_by WHERE n.contact_id = :id ORDER BY n.created_at, n.id");
$stmt->execute([':id' => $id]);
$notes = $stmt->fetchAll();

$switchTo= strtolower($c["type"]) == "support" ? "Sales Lead" : "Support";
ob_start();
?>

<div id="contact-header">
    <div>
        <h1><?= e($c["title"] . '. ' . $c["firstname"] . ' ' . $c["lastname"]) ?></h1>
        <p>Created on: <?= e(date('F j, Y, \a\t g:ia', strtotime($c["created_at"]))) ?> by <?= e($c["creator_name"]) ?></p>
        <p>Updated on: <?= e(date('F j, Y, \a\t g:ia', strtotime($c["updated_at"]))) ?></p>
    </div>
    <div id="contact-buttons">
        <button class="contact-control" data-action="assign" onclick="onClick_contact_assignToMe(event)" data-id="<?= (int)$c["id"] ?>">Assign to me</button>
        <button class="contact-control <?=(strtolower($c["type"]) == "support" ? "contact-type-sales" : "contact-type-support") ?>" onclick="onClick_contact_switchRole(event)" data-id="<?= (int)$c["id"] ?>">Switch to <?= $switchTo ?></button>
    </div>
</div>

<div id="contact-details">
    <div>Email<br><?= e($c["email"]) ?></div>
    <div>Telephone<br><?= e($c["telephone"]) ?></div>
    <div>Company<br><?= e($c["company"]) ?></div>
    <div>Assigned To<br><?= e($c["assigned_name"]) ?></div>
</div>

<div id="contact-notes">
    <h2>Notes</h2>
    <?php foreach ($notes as $n): ?>
        <div class="contact-note">
            <strong><?= e($n["author"]) ?></strong>
            <p><?= nl2br(e($n["comment"])) ?></p>
            <small><?= e(date('F j, Y \a\t g:ia', strtotime($n["created_at"]))) ?></small>
        </div>
    <?php endforeach; ?>

    <div id="note-message" class="form-message" hidden></div>
    <form id="note-form" action="api/note.php" method="post">
        <input type="hidden" name="contact_id" value="<?= (int)$c["id"] ?>">
        <label>Add a note about <?= e($c["firstname"]) ?>
            <textarea name="comment" rows="4" placeholder="Enter details here"></textarea>
        </label>
        <button type="submit">Add Note</button>
    </form>
</div>

<?php echo json_encode(["success" => true, "html" => ob_get_clean()]);