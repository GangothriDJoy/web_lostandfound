<?php
include 'config.php'; // make sure this contains PDO connection $conn

header('Content-Type: application/json');

$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';
$categories = $_GET['categories'] ?? '';
$fromDate = $_GET['fromDate'] ?? '';
$toDate = $_GET['toDate'] ?? '';
$sort = $_GET['sort'] ?? 'most_recent';

$sql = "SELECT * FROM items WHERE 1=1";
$params = [];

// Search filter
if(!empty($search)){
    $sql .= " AND (item_name LIKE ? OR description LIKE ? OR location LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

// Status filter
if(!empty($status)){
    $statuses = explode(',', $status);
    $in = implode(',', array_fill(0, count($statuses), '?'));
    $sql .= " AND type IN ($in)";
    $params = array_merge($params, $statuses);
}

// Category filter
if(!empty($categories)){
    $cats = explode(',', $categories);
    $in = implode(',', array_fill(0, count($cats), '?'));
    $sql .= " AND category IN ($in)";
    $params = array_merge($params, $cats);
}

// Date range
if(!empty($fromDate)){
    $sql .= " AND date_reported >= ?";
    $params[] = $fromDate;
}
if(!empty($toDate)){
    $sql .= " AND date_reported <= ?";
    $params[] = $toDate;
}

// Sorting
switch($sort){
    case 'oldest': $sql .= " ORDER BY date_reported ASC"; break;
    case 'az': $sql .= " ORDER BY item_name ASC"; break;
    case 'za': $sql .= " ORDER BY item_name DESC"; break;
    case 'most_recent':
    default: $sql .= " ORDER BY date_reported DESC";
}

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'total' => count($items),
    'items' => $items
]);
