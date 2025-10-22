<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $itemName = $_POST['itemName'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $locationFound = $_POST['locationFound'];
    $dateFound = $_POST['dateFound'];
    $storageLocation = $_POST['storageLocation'];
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
            (item_name, category, description, location, date_reported, phone, email, image, status, type, storage_location)
            VALUES 
            (:itemName, :category, :description, :location, :dateReported, :phone, :email, :image, 'pending', 'found', :storageLocation)";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':itemName'=>$itemName,
            ':category'=>$category,
            ':description'=>$description,
            ':location'=>$locationFound,
            ':dateReported'=>$dateFound,
            ':phone'=>$phone,
            ':email'=>$email,
            ':image'=>$imagePath,
            ':storageLocation'=>$storageLocation
        ]);

        echo "<script>alert('Found item reported successfully!'); window.location='dashboard.php';</script>";

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>
