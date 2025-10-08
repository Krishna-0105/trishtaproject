<?php
require_once 'db_connect.php';

header('Content-Type: application/json');

try {
    $stmt = $conn->prepare("SELECT * FROM vacancies ORDER BY created_at DESC");
    $stmt->execute();
    
    $vacancies = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'vacancies' => $vacancies
    ]);
} catch(PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error fetching vacancies'
    ]);
}
?>