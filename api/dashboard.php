<?php
/*File: api/dashboard.php
 * Purpose: Returns the Home screen HTML.
*/
require_once "../includes/auth.php";
require_once "../includes/db.php";
header('Content-Type: application/json');

$response = array();
$response["success"] = false;
$response["html"] = "";

if (getUserID() != -1) {   // any logged-in user (Admin or Member) can see the dashboard
    $response["success"] = true;

    $stmt = $pdo->prepare('SELECT * FROM Contacts ORDER BY firstname, lastname');
    $stmt->execute();
    $getContacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $contactHtml = "";
    foreach ($getContacts as $contact) {
        $contactHtml .= sprintf(
            '<tr><td>%s. %s %s</td><td>%s</td><td>%s</td><td><div class="dashboard-contact-type">%s</div></td><td><button class="dashboard-view-contact" data-id="%d">View</button></td><td hidden>%d</td></tr>',
            e($contact["title"]), e($contact["firstname"]), e($contact["lastname"]), e($contact["email"]), e($contact["company"]), e($contact["type"]), (int)$contact["id"], getUserID() == $contact["assigned_to"] ? 1 : 0
        );
    }
    
    $response["html"] = <<<HTML
    <div id="dashboard-header">
        <h1>Dashboard</h1>
        <button id="dashboard-new-contact" onclick="loadPage('new_contact.php')">Add Contact</button>
    </div>
    <div id="dashboard-table-container">
        <div id="dashboard-table-filter">
            <h3>Filter By</h3>
            <ul>
                <li><button>All</button></li>
                <li><button>Sales Lead</button></li>
                <li><button>Support</button></li>
                <li><button>Assigned to Me</button></li>
            </ul>
        </div>
        <table id="dashboard-table">
            <tr id="dashboard-table-header">
                <th>Name</th>
                <th>Email</th>
                <th>Company</th>
                <th>Type</th>
                <th></th>
                <th hidden></th>
            </tr>
            $contactHtml
        </table>
        <script type="text/javascript">
            jQuery("#dashboard-table-filter button").click(function(event) {
                jQuery("#dashboard-table-filter button").removeClass("last-clicked");
                jQuery(event.target).addClass("last-clicked");
                onClick_dashboard_filter(event);
            })

            jQuery("#dashboard-table-filter button")[0].click();
        </script>
    </div>
    HTML;   
}

echo json_encode($response);