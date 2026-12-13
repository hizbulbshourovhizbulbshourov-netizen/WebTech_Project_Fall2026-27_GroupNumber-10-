<?php

class Database{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "admin";
    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if($this->conn->connect_error)
            {
                die("Database Connection Failed".$this->conn->connect_error);
            }
        $this->conn->set_charset("utf8mb4");
    }

    public function __destruct()
    {
        if($this->conn)
            {
                $this->conn->close();
            }
    }

    public function adminExist($username, $email)
    {
        $sql = "SELECT id FROM admins WHERE username = ? OR email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    public function createAdmin($fullname, $username, $email, $phone, $department, $joindate, $access, $password)
    {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO admins (fullname, username, email, phone, department, joindate, access, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssssss", $fullname, $username, $email, $phone, $department, $joindate, $access, $hashpassword);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function loginAdmin($login, $password)
    {
        $sql = "SELECT id, fullname, username, password FROM admins WHERE username = ? OR email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $login, $login);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if($user && password_verify($password, $user["password"]))
            {
                return $user;
            }
        return null;
    }
}
