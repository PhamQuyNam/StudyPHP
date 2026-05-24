<?php
// include 'db.php';
include ("staffResourceDAO.php");

// header("Content-Type: application/json");

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

$staffResources = new staffResources();

switch ($method) {
    case 'GET':
        $employees = $staffResources->getAllStaffResources();
        echo json_encode($employees);
        break;
    default:
        echo json_encode(['message' => 'Method not allowed']);
}

?>
