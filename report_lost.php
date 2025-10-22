<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $itemName = $_POST['itemName'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    $dateLost = $_POST['dateLost'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    $imagePath = "";
    if (!empty($_FILES['imageUpload']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $imagePath = $targetDir . basename($_FILES['imageUpload']['name']);
        move_uploaded_file($_FILES['imageUpload']['tmp_name'], $imagePath);
    }

    try {
        $sql = "INSERT INTO items 
            (item_name, category, description, location, date_reported, phone, email, image, status, type)
            VALUES 
            (:itemName, :category, :description, :location, :dateReported, :phone, :email, :image, 'pending', 'lost')";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':itemName'=>$itemName,
            ':category'=>$category,
            ':description'=>$description,
            ':location'=>$location,
            ':dateReported'=>$dateLost,
            ':phone'=>$phone,
            ':email'=>$email,
            ':image'=>$imagePath
        ]);

        echo "<script>alert('Lost item reported successfully!'); window.location='dashboard.php';</script>";

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>
