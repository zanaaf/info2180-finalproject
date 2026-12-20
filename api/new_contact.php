<?php
/*File: api/new_contact.php
 *Purpose: GET request returns the New Contact form. POST request validates and saves contact info.*/

require_once '../includes/auth.php';
require_once '../includes/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])){
    echo json_encode(["success"=> false, "html"=> ""]);
    exit;}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title     = trim($_POST['title'] ?? '');
    $firstName = trim($_POST['first-name'] ?? '');
    $lastName  = trim($_POST['last-name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $company   = trim($_POST['company'] ?? '');
    $type      = trim($_POST['type'] ?? '');
    $assignedTo = filter_input(INPUT_POST, 'assign', FILTER_VALIDATE_INT);

    $createdBy = $_SESSION['user_id'];

    try {
        $sql = "INSERT INTO Contacts 
                (title, firstname, lastname, email, telephone, company, type, assigned_to, created_by, created_at, updated_at)
                VALUES 
                (:title, :firstname, :lastname, :email, :telephone, :company, :type, :assigned_to, :created_by, NOW(), NOW())";

        $insertStmt = $pdo->prepare($sql);
        $insertStmt->execute([
            ':title'       => htmlspecialchars($title, ENT_QUOTES, 'UTF-8'),
            ':firstname'   => htmlspecialchars($firstName, ENT_QUOTES, 'UTF-8'),
            ':lastname'    => htmlspecialchars($lastName, ENT_QUOTES, 'UTF-8'),
            ':email'       => filter_var($email, FILTER_SANITIZE_EMAIL),
            ':telephone'   => htmlspecialchars($telephone, ENT_QUOTES, 'UTF-8'),
            ':company'     => htmlspecialchars($company, ENT_QUOTES, 'UTF-8'),
            ':type'        => htmlspecialchars($type, ENT_QUOTES, 'UTF-8'),
            ':assigned_to' => $assignedTo,
            ':created_by'  => $createdBy
        ]);

        echo json_encode(["success"=> true, "message"=> 'New contact added successfully!']);
        exit;

    } catch (PDOException $e) {
        echo json_encode(["success"=> false, "message"=> 'Database error: Could not save contact. Please try again.']);
        exit;
    }

}

$stmt = $pdo->query("SELECT id, firstname, lastname FROM Users ORDER BY firstname ASC, lastname ASC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
ob_start();
?>

    <div id= "new-contact-heading"><h1>New Contact</h1></div>

    <div id="new-contact-message" hidden></div>

    <form method="POST" action="api/new_contact.php" id="new-contact-form" onsubmit="onSubmit_NewContact(event)">
        <div id= "new-contact-title" class= "label-box">
            <label for= "new-contact-title-box">Title</label>
            <select id= "new-contact-title-box" name= "title" required>
                <option value= "Mr">Mr</option>
                <option value= "Ms">Ms</option>
                <option value= "Mrs">Mrs</option>
            </select>
        </div>

        <div id= "new-contact-first-name" class= "label-box">
            <label for= "new-contact-first-name-box">First Name</label>
            <input type= "text" id= "new-contact-first-name-box" class= "new-contact-box" name= "first-name" placeholder= "Jane" required>
        </div>

        <div id= "new-contact-last-name" class= "label-box">
            <label for= "new-contact-last-name-box">Last Name</label>
            <input type= "text" id= "new-contact-last-name-box" class= "new-contact-box" name= "last-name" placeholder= "Doe" required>
        </div>

        <div id= "new-contact-email" class= "label-box">
            <label for= "new-contact-email-box">Email</label>
            <input type= "email" id= "new-contact-email-box" class= "new-contact-box" name= "email" placeholder= "something@example.com" required>
        </div>

        <div id= "new-contact-telephone" class= "label-box">
            <label class= "new-contact-telephone-box">Telephone</label>
            <input type= "text" inputmode= "numeric" id= "new-contact-telephone-box" class= "new-contact-box" name= "telephone" required>
        </div>

        <div id= "new-contact-company" class= "label-box">
            <label for= "new-contact-company-box">Company</label>
            <input type= "text" id= "new-contact-company-box" class= "new-contact-box" name= "company" required>
        </div>

        <div id= "new-contact-type" class= "label-box">
            <label for= "new-contact-type-box">Type</label>
            <select id= "new-contact-type-box" class= "new-contact-box" name= "type" required>
                <option value= "Sales Lead">Sales Lead</option>
                <option value= "Support">Support</option>
            </select>
        </div>

        <div id= "new-contact-assign" class= "label-box">
            <label for= "new-contact-assign-box">Assigned To</label>
            <select id= "new-contact-assign-box" class= "new-contact-box" name= "assign" required>
                <?php foreach ($users as $user): ?>
                    <option value="<?= htmlspecialchars($user['id']) ?>">
                        <?= htmlspecialchars($user['firstname'] . ' ' . $user['lastname']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type= "submit" id= "new-contact-save-button">Save</button>
    </form>

<?php echo json_encode(["success"=> true, "html" => ob_get_clean()]);