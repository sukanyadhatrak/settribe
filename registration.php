<?php
include 'connection.php'; // Include the database connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['$fullname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $mobileNumber = $_POST['mobileNumber'];
    $gender = $_POST['gender'];
    $country = $_POST['country'];

    // Basic validation
    if (empty($fullname) || empty($email) || empty($password) || empty($confirm_password)  || empty($mobileNumber) || empty($gender) || empty($country)) {
        echo "All fields are required.";
    } elseif ($password != $confirm_password) {
        echo "Passwords do not match.";
    } else {
        // Hash the password for security
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Prepare and bind
        $stmt = $conn->prepare("INSERT INTO registrationform (Full_Name, Email, Password, Mobile, Gender, Country) VALUES (?, ?, ?, ?, ?, ?)")
        $stmt->bind_param("sssss", $fullname, $email, $hashed_password, $mobileNumber, $gender, $country);

        if ($stmt->execute()) {
            echo "Registration successful!";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}
$conn->close();
?>