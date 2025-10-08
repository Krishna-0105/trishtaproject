<?php
session_start();
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    try {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['user_type'] = $user['user_type'];
            
            header("Location: ../index.html?success=login");
            exit();
        } else {
            header("Location: ../login.html?error=invalid");
            exit();
        }
    } catch(PDOException $e) {
        header("Location: ../login.html?error=database");
        exit();
    }
} else {
    header("Location: ../login.html");
    exit();
}
?>