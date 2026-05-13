<?php
$conn = mysqli_connect("localhost", "root", "", "portfolio_db");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $sql = "INSERT INTO messages (name, email, message) VALUES ('$name', '$email', '$message')";
    
    if (mysqli_query($conn, $sql)) {
        echo "Message saved to database!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>