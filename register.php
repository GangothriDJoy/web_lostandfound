<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $role  = $_POST['role'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if passwords match
    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match'); window.history.back();</script>";
        exit;
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        // Prepare SQL statement
        $sql = "INSERT INTO users (name, email, phone, role, password) 
                VALUES (:name, :email, :phone, :role, :password)";
        $stmt = $conn->prepare($sql);

        // Bind parameters
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':role', $role);
        $stmt->bindParam(':password', $hashed_password);

        // Execute query
        $stmt->execute();

        // Success message
        echo "<script>alert('Account created! Please log in.'); window.location='loginregister.html';</script>";

    } catch (PDOException $e) {
        // Handle duplicate email error
        if ($e->getCode() == 23000) {
            echo "<script>alert('Email already registered'); window.history.back();</script>";
        } else {
            echo "<script>alert('Error: " . $e->getMessage() . "'); window.history.back();</script>";
        }
    }
} else {
    // If not POST request
    echo "<script>alert('Invalid request'); window.location='loginregister.html';</script>";
}
?>
