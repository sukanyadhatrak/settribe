<?php
 include 'connection.php';


$RegId = $_GET['RegId'];

$sql = "DELETE FROM registrationform WHERE RegId=$RegId";
if($connection->query($sql)){
    header("Location: index.php"); // redirect back to list
}
?>