<?php
include __DIR__ . '/../bootstrap.php';
include __DIR__ . '/../src/Controller/EmployeeController.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: OPTIONS,GET,POST,PUT,DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = explode( '/', $uri );


if ($uri[4] !== 'employees') {
    header("HTTP/1.1 404 Not Found");
    exit();
}

// the user id is, of course, optional and must be a number:
$userId = null;
if (isset($uri[5])) {
    $userId = (int) $uri[5];
}

$requestMethod = $_SERVER["REQUEST_METHOD"];

// pass the request method and user ID to the EmployeeController and process the HTTP request:
$controller = new EmployeeController($dbConnection, $requestMethod, $userId);
$controller->processRequest();
?>