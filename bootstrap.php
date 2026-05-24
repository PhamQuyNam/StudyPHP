<?php


include __DIR__ . '/src/System/DatabaseConnector.php';

// $dotenv = new DotEnv(__DIR__);
// $dotenv->load();
// $databaseConnection = new DatabaseConnection();

$dbConnection = (new DatabaseConnector())->getConnection();


?>