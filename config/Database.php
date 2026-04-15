<?php

class Database
{
    // DB Params (override with DB_HOST, DB_NAME, DB_USER, DB_PASS)
    private $host = 'localhost';
    private $db_name = 'recruitment_site';
    private $username = 'recruitment';
    private $password = 'recruitment';
    private $conn;

    public function __construct()
    {
        $host = getenv('DB_HOST');
        if ($host !== false && $host !== '') {
            $this->host = $host;
        }
        $name = getenv('DB_NAME');
        if ($name !== false && $name !== '') {
            $this->db_name = $name;
        }
        $user = getenv('DB_USER');
        if ($user !== false && $user !== '') {
            $this->username = $user;
        }
        $pass = getenv('DB_PASS');
        if ($pass !== false) {
            $this->password = $pass;
        }
    }

    //DB Connect
    public function connect()
    {
        $this->conn = null;

        try {
            $this->conn = new PDO('mysql:host=' . $this->host . ';dbname=' . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $this->conn->setAttribute(PDO::MYSQL_ATTR_USE_BUFFERED_QUERY, true);
            $this->conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

        } catch (PDOException $e) {
            echo 'Connection Error: ' . $e->getMessage();
        }

        return $this->conn;
    }
}
