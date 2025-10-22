<?php
include 'config.php';

$itemId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($itemId <= 0) {
    die("Invalid item ID.");
}

// Update status in database
$stmt = $conn->prepare("UPDATE items SET status='returned' WHERE id=?");
if ($stmt->execute([$itemId])) {
    echo "Item marked as returned successfully!";
} else {
    echo "Failed to update item status.";
}
?>
