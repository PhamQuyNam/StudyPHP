<?php
    class systemConfig {
        public $dbConnect;
        private $servername = "localhost";
        private $username = "root";
        private $port = "3307";
        private $password = "";
        private $dbname ="staff";

        function __construct(){

        }

        function __destruct() {
            $this->dbConnect = null;
        }

        function connectDB(){
            try{
                $this->dbConnect = new PDO("mysql:host=$this->servername;dbname=$this->dbname;port=$this->port", $this->username, $this->password);
                $this->dbConnect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                return $this->dbConnect;
            }catch(PDOException $e){
                return null; 
            }
        }
        function sendResponse($status = 200, $body = "", $content_type = "application/json")
        {
            $status_header = 'HTTP/1.1 ' . $status . ' ' . $this->getStatusCodeMessage($status);
            header($status_header);
            header('Content-type: ' . $content_type);
            echo $body;
        }

        function getStatusCodeMessage($status)
        {
            $codes = array(
                200 => 'OK',
                400 => 'Bad Request',
                401 => 'Unauthorized',
                404 => 'Not Found',
                500 => 'Internal Server Error'
            );

            return (isset($codes[$status])) ? $codes[$status] : '';
        }


    }

?>