<?php
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $school_name = trim($_POST['school_name']);
    $school_address = trim($_POST['school_address']);
    $city = trim($_POST['city']);
    $state = trim($_POST['state']);
    $pincode = trim($_POST['pincode']);
    $subject = trim($_POST['subject']);
    $grade_level = trim($_POST['grade_level']);
    $num_teachers = intval($_POST['num_teachers']);
    $contact_person = trim($_POST['contact_person']);
    $contact_email = trim($_POST['contact_email']);
    $contact_phone = trim($_POST['contact_phone']);
    $additional_info = trim($_POST['additional_info']);

    $stmt = $conn->prepare("INSERT INTO vacancies (school_name, school_address, city, state, pincode, subject, grade_level, num_teachers, contact_person, contact_email, contact_phone, additional_info) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    if ($stmt) {
        $stmt->bind_param(
            "ssssssssssss",
            $school_name,
            $school_address,
            $city,
            $state,
            $pincode,
            $subject,
            $grade_level,
            $num_teachers,
            $contact_person,
            $contact_email,
            $contact_phone,
            $additional_info
        );

        if ($stmt->execute()) {
            header("Location: ../vacancies.html?success=posted");
            exit();
        } else {
            header("Location: ../school_vacancy.html?error=execute");
            exit();
        }
    } else {
        header("Location: ../school_vacancy.html?error=prepare");
        exit();
    }
} else {
    header("Location: ../school_vacancy.html");
    exit();
}
?>
