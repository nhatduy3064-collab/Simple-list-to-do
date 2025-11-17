<?php
require_once __DIR__ . '/../config/DatabaseConnection.php';

class TaskModel {
    private $dbConnection;
    
    public function __construct() {
        $database = new DatabaseConnection();
        $this->dbConnection = $database->getConnection();
    }
    
    public function getAllTasksForUser($userId, $statusFilter = null, $sortBy = 'due_date') {
        $query = "SELECT * FROM tasks WHERE user_id = :user_id";
        $params = [':user_id' => $userId];
        
        if ($statusFilter && $statusFilter !== 'all') {
            $query .= " AND status = :status";
            $params[':status'] = $statusFilter;
        }
        
        $validSortColumns = ['due_date', 'created_at', 'title'];
        $sortColumn = in_array($sortBy, $validSortColumns) ? $sortBy : 'due_date';
        $query .= " ORDER BY {$sortColumn} ASC";
        
        $statement = $this->dbConnection->prepare($query);
        $statement->execute($params);
        return $statement->fetchAll();
    }
    
    public function getTaskById($taskId, $userId) {
        $query = "SELECT * FROM tasks WHERE id = :id AND user_id = :user_id";
        $statement = $this->dbConnection->prepare($query);
        $statement->execute([
            ':id' => $taskId,
            ':user_id' => $userId
        ]);
        return $statement->fetch();
    }
    
    public function createNewTask($userId, $taskTitle, $taskDescription, $dueDate) {
        $query = "INSERT INTO tasks (user_id, title, description, due_date, status) 
                  VALUES (:user_id, :title, :description, :due_date, 'pending')";
        $statement = $this->dbConnection->prepare($query);
        $statement->execute([
            ':user_id' => $userId,
            ':title' => $taskTitle,
            ':description' => $taskDescription ?: null,
            ':due_date' => $dueDate ?: null
        ]);
        return $this->dbConnection->lastInsertId();
    }
    
    public function updateTask($taskId, $userId, $taskTitle, $taskDescription, $dueDate, $taskStatus) {
        $query = "UPDATE tasks SET title = :title, description = :description, 
                  due_date = :due_date, status = :status 
                  WHERE id = :id AND user_id = :user_id";
        $statement = $this->dbConnection->prepare($query);
        return $statement->execute([
            ':title' => $taskTitle,
            ':description' => $taskDescription ?: null,
            ':due_date' => $dueDate ?: null,
            ':status' => $taskStatus,
            ':id' => $taskId,
            ':user_id' => $userId
        ]);
    }
    
    public function deleteTask($taskId, $userId) {
        $query = "DELETE FROM tasks WHERE id = :id AND user_id = :user_id";
        $statement = $this->dbConnection->prepare($query);
        return $statement->execute([
            ':id' => $taskId,
            ':user_id' => $userId
        ]);
    }
}

