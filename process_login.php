<?php
session_start();
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;

// Load users data
$jsonData = file_get_contents("users.json");
$data = json_decode($jsonData, true);

// ✅ Check if form is submitted
if (!isset($_POST['username']) || !isset($_POST['password'])) {
    echo "Please login using the form.";
    exit();
}

// Get input safely
$inputUser = trim($_POST['username']);
$inputPassword = trim($_POST['password']);

// Check empty fields
if (empty($inputUser) || empty($inputPassword)) {
    echo "Username and password are required.";
    exit();
}

$userFound = false;

// Loop through users
foreach ($data['users'] as &$user) {
    if ($user['username'] === $inputUser) {
        $userFound = true;

        // Verify password
        if (password_verify($inputPassword, $user['password'])) {

            // Generate OTP
            $otp = rand(100000, 999999);

            $user['otp'] = $otp;
            $user['otp_expiry'] = time() + 300; // 5 minutes

            // Save updated data
            file_put_contents("users.json", json_encode($data, JSON_PRETTY_PRINT));

            // Store session
            $_SESSION['temp_user'] = $inputUser;
            $_SESSION['temp_role'] = $user['role'];

            // Send Email using PHPMailer
            $mail = new PHPMailer(true);

            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'reyahperolino@gmail.com';
                $mail->Password = 'ylsx ddfg rlqd qspx'; // app password
                $mail->SMTPSecure = 'tls';
                $mail->Port = 587;

                $mail->setFrom('reyahperolino@gmail.com', 'Login Security');
                $mail->addAddress($user['email']);

                $mail->Subject = "Your OTP Code";
                $mail->Body = "Your Login OTP code is: $otp";

                $mail->send();

                // Redirect to OTP page
                header("Location: otp_verification.php");
                exit();

            } catch (Exception $e) {
                echo "Email could not be sent. Error: " . $mail->ErrorInfo;
                exit();
            }

        } else {
            echo "Invalid password.";
            exit();
        }
    }
}

// If username not found
if (!$userFound) {
    echo "Invalid username.";
}
?>