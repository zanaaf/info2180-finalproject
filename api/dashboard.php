<?php
/*File: api/dashboard.php
 * Purpose: Returns the Home screen HTML.
*/
require_once "../includes/auth.php";

$response = array();
$response["success"] = false;
$response["html"] = "";

if (isAdmin()) {
    $response["success"] = true;
    $response["html"] = <<<HTML
        <p>Pretend there's an admin homepage here.</p>
    HTML;   
}

echo json_encode($response);