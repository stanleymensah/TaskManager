<?php 
class Database {
    private static $conn = null;

    private function __construct() {
        $host = 'localhost';
        $user = 'root';
        $password = '';
        $database = 'task_manager';

        self::$conn = mysqli_connect($host, $user, $password, $database);

        if (!self::$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }
    }

    public static function getConnection() {
        if (self::$conn === null) {
            new self(); // Calls the private constructor to create the connection
        }
        return self::$conn;
    }
    
}

?>