<?php 
require('../config/connection.php');
session_start();



if(isset($_POST['submit'])) {
    $message = $_POST['message'];
     $messageSubject = $_POST['messageSubject'];
     $fullmessage = $message . ' ' .$messageSubject;
    // Insert the message into the database
    $query = "SELECT * FROM  set Status (user_id, status,) VALUES ($user_id, $fullmessage)";
    if (mysqli_query($connection, $query)) {
        echo "Message sent successfully.";
    } else {
        echo "Error: " . mysqli_error($connection);
    }
}





?>