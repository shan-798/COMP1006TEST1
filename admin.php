<?php
require "includes/connect.php";

// update form

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
//sanitize and trim white spaces from input
  $firstName = trim($_POST['first_name'] ?? '');
  $lastName  = trim($_POST['last_name'] ?? '');
  $email     = trim($_POST['email'] ?? '');
  $phone     = trim($_POST['phone'] ?? '');

    $sql = "UPDATE event_manager
            SET first_name = :first_name,
                last_name = :last_name,
                email = :email,
                phone = :phone
            WHERE registrations = :registrations";

    $stmt->bindParam(':first_name', $firstName);
    $stmt->bindParam(':last_name', $lastName);
    $stmt->bindParam(':phone', $phone);
    $stmt->bindParam(':email', $email);

    $stmt->execute();

}

// delete data

$sql = "DELETE from event_manager WHERE registrations = :registrations"; 
 
$stmt = $pdo->prepare($sql); 
$stmt->bindParam(':registrations', $registrations);
$stmt->execute(); 
?>