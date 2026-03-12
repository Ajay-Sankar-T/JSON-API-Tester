<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *'); // For testing
header('Access-Control-Allow-Methods: GET');

require 'config.php';

$query = $_GET['q'] ?? '';
$response = ['status' => 'error', 'message' => 'No search term'];

if (!empty($query)) {
    $stmt = $mysqli->prepare("SELECT id, name, roll_no, email, course FROM students 
                              WHERE name LIKE ? OR roll_no LIKE ? OR email LIKE ? OR course LIKE ? 
                              LIMIT 50");
    $like = "%$query%";
    $stmt->bind_param("ssss", $like, $like, $like, $like);
    $stmt->execute();
    $results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    
    $response = [
        'status' => 'success',
        'query' => $query,
        'count' => count($results),
        'results' => $results
    ];
}

echo json_encode($response, JSON_PRETTY_PRINT);
?>
