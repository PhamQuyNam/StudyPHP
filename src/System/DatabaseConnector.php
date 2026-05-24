<?php
class DatabaseConnector {

    private $dbConnection = null;

    public function __construct()
    {
        $servername = "localhost";
        $username = "root";
        $port = "3307";
        $password = "";
        $dbname ="staff";

        try {
            $this->dbConnection = new PDO(
                "mysql:host=$servername;port=$port;charset=utf8mb4;dbname=$dbname",
                $username,
                $password
            );
            $this->dbConnection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            exit($e->getMessage());
        }
    }

    public function getConnection()
    {
        return $this->dbConnection;
    }

    public function __destruct()
    {
        $this->dbConnection = null;
    }

    
}

?>