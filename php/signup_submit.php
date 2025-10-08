<?php
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $user_type = $_POST['user_type'];
    
    if (strlen($password) < 6) {
        header("Location: ../signup.html?error=password_short");
        exit();
    }
    
    if ($password !== $confirm_password) {
        header("Location: ../signup.html?error=password_mismatch");
        exit();
    }
    
    if (!in_array($user_type, ['volunteer', 'school'])) {
        header("Location: ../signup.html?error=invalid_type");
        exit();
    }
    
    try {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            header("Location: ../signup.html?error=email_exists");
            exit();
        }
        
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $conn->prepare("INSERT INTO users (fullname, email, password, user_type) VALUES (:fullname, :email, :password, :user_type)");
        
        $stmt->bindParam(':fullname', $fullname);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->bindParam(':user_type', $user_type);
        
        $stmt->execute();
        
        header("Location: ../login.html?success=signup");
        exit();
    } catch(PDOException $e) {
        header("Location: ../signup.html?error=database");
        exit();
    }
} else {
    header("Location: ../signup.html");
    exit();
}
?>