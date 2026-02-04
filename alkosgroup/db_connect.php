<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'architecture_db');

// Create connection
try {
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if (!$conn) {
        throw new Exception("Connection failed: " . mysqli_connect_error());
    }
    
    // Set charset to UTF-8
    mysqli_set_charset($conn, "utf8mb4");
    
} catch (Exception $e) {
    $conn = null;
}

// Function to get all projects
function getAllProjects($connection) {
    $sql = "SELECT p.*, c.name as kategoria 
            FROM projects p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.status = 'completed'
            ORDER BY p.created_at DESC";
    $result = mysqli_query($connection, $sql);
    return $result ? $result : false;
}

// Function to get projects by category
function getProjectsByCategory($connection, $category_id) {
    $sql = "SELECT p.*, c.name as kategoria 
            FROM projects p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.category_id = $category_id AND p.status = 'completed'
            ORDER BY p.created_at DESC";
    $result = mysqli_query($connection, $sql);
    return $result ? $result : false;
}

// Function to get residential units
function getResidentialUnits($connection) {
    $sql = "SELECT * FROM residential_units WHERE status IN ('available', 'under_construction') ORDER BY created_at DESC";
    $result = mysqli_query($connection, $sql);
    return $result ? $result : false;
}

// Function to get categories
function getCategories($connection) {
    $sql = "SELECT * FROM categories ORDER BY name";
    $result = mysqli_query($connection, $sql);
    return $result ? $result : false;
}

function getLatestProjects($connection, $limit = 3) {
    $limit = intval($limit);
    if ($limit <= 0) $limit = 3;
    $sql = "SELECT p.*, c.name as kategoria
            FROM projects p
            LEFT JOIN categories c ON p.category_id = c.id
            ORDER BY p.created_at DESC
            LIMIT $limit";
    $result = mysqli_query($connection, $sql);
    return $result ? $result : false;
}
?>
