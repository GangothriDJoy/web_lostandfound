<?php
// homepage.php
include 'config.php'; // make sure this connects to your database

header('Content-Type: application/json');

try {
    // Fetch the 5 most recent items
    $stmt = $conn->prepare("SELECT id, item_name, category, type, location, date_reported, image 
                            FROM items 
                            ORDER BY date_reported DESC 
                            LIMIT 5");
    $stmt->execute();
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($items);
} catch (PDOException $e) {
    echo json_encode([]);
}
