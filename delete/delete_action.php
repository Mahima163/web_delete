<?php
include 'dbconnect.php';

$id = $_POST['id'];

$sql = "DELETE FROM students WHERE id='$id'";

if ($conn->query($sql) === TRUE) {
    if ($conn->affected_rows > 0) {
        echo "Record deleted successfully.";
    } else {
        echo "No record found.";
    }
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>