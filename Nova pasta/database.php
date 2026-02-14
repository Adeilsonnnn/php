<?php 
    class DataBase{
        public $servername;
        public $username;
        public $password;
        public $dbname;
      


        function set($servername, $username , $password , $dbname) {
            $this->servername = $servername;
            $this->username = $username;
            $this->password = $password;
            $this->dbname = $dbname;
          }
        

        function connectDB(){
            // Create connection
            $conn = new mysqli($this->servername, $username, $password, $dbname);

            // Check connection
            if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
            }
            echo "Connected successfully";
        }
    }
?>