<?php
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $location = $_POST['location'];
    $contact = $_POST['contact'];

    $sql = "INSERT INTO restaurants (name, location, contact_number) VALUES ('$name', '$location', '$contact')";
    if ($conn->query($sql) === TRUE) {
        echo "Restaurant added successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
