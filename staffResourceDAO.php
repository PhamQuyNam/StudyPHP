<?php

    include("systemConfig.php");
    class staffResources {
        private $dbReference;
        public $dbConnect;
        public $result;

        function __construct(){

        }

        function __destruct(){

        }

        //get images
        function getAllStaffResources(){
            $this->dbReference = new systemConfig();
            $this->dbConnect = $this->dbReference->connectDB();
            if ($this->dbConnect == NULL) {
                $this->dbReference->sendResponse(503,'{“error_message”:' . $this->dbReference->getStatusCodeMessage(503).'}');
            }else{
                $stmt = $this->dbConnect->query("SELECT * FROM employees");
                $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $this->dbReference->sendResponse(200,"{\"items\":\n" . json_encode($employees) . "\n}");
            }
        }
    }
?>
