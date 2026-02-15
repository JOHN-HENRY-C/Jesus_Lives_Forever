<?php
// Run this script once to create the magazines table
include("config.php");

$sql = "CREATE TABLE IF NOT EXISTS magazines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    language VARCHAR(50),
    month VARCHAR(20),
    year INT,
    pdf_file VARCHAR(255),
    cover_image VARCHAR(255),
    status TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if(mysqli_query($conn, $sql)) {
    echo "Magazines table created successfully!";
} else {
    echo "Error creating table: " . mysqli_error($conn);
}
?>
