<?php
include_once("admin/config.php");

if(isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    $magazine = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM magazines WHERE id = $id AND status = 1"));

    if($magazine) {
        header('Content-Type: application/json');
        echo json_encode($magazine);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Magazine not found']);
    }
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request']);
}
?>
