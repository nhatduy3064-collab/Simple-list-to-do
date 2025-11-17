<?php
require_once __DIR__ . '/../config/DatabaseConnection.php';

class UserModel {
    private $dbConnection;
    
    public function __construct() {
        $database = new DatabaseConnection();
        $this->dbConnection = $database->getConnection();
    }
    
    public function createNewUser($userName, $emailAddress, $plainPassword) {
        $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);
        $query = "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)";
        $statement = $this->dbConnection->prepare($query);
        $statement->execute([
            ':username' => $userName,
            ':email' => $emailAddress,
            ':password' => $hashedPassword
        ]);
        return $this->dbConnection->lastInsertId();
    }
    
    public function findUserByUsername($userName) {
        $query = "SELECT * FROM users WHERE username = :username";
        $statement = $this->dbConnection->prepare($query);
        $statement->execute([':username' => $userName]);
        return $statement->fetch();
    }
    
    public function verifyUserCredentials($userName, $plainPassword) {
        $userData = $this->findUserByUsername($userName);
        if ($userData && password_verify($plainPassword, $userData['password'])) {
            return $userData;
        }
        return false;
    }
    
    public function checkUsernameExists($userName) {
        $query = "SELECT COUNT(*) FROM users WHERE username = :username";
        $statement = $this->dbConnection->prepare($query);
        $statement->execute([':username' => $userName]);
        return $statement->fetchColumn() > 0;
    }
    
    public function checkEmailExists($emailAddress) {
        $query = "SELECT COUNT(*) FROM users WHERE email = :email";
        $statement = $this->dbConnection->prepare($query);
        $statement->execute([':email' => $emailAddress]);
        return $statement->fetchColumn() > 0;
    }
}

