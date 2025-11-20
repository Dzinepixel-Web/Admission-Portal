<?php
session_start();
include 'emailcon/smtp/PHPMailerAutoload.php';
$mail = new PHPMailer(true);
require 'dashboard/connection.php';
if ((isset($_POST['action'])) && ($_POST['action'] == "loginu")) {
    $email = $_POST["user_name"];

    if (empty($email)) {
        echo "Email is required!";
        exit;
    }

    // Generate a new password
    $new_password = substr(str_shuffle("abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789"), 0, 6);

    // Check if the user exists
    $check_query = "SELECT * FROM cr_callback WHERE applicant_email_id = ?";
    $stmt = mysqli_prepare($mysqli, $check_query);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
 
    if ($result->num_rows > 0) {
        // User exists, update password
        $update_query = "UPDATE student_admission_form SET userpassword = ? WHERE email_address = ?";
        $stmt = mysqli_prepare($mysqli, $update_query);
        mysqli_stmt_bind_param($stmt, "ss", $new_password, $email);
        mysqli_stmt_execute($stmt);
        $message = "Your password has been updated. Check your email.";
    } else {
        
        // User does not exist, create new record
        // $insert_query = "INSERT INTO student_admission_form (email_address, userpassword) VALUES (?, ?)";
        // $stmt = mysqli_prepare($mysqli, $insert_query);
        // mysqli_stmt_bind_param($stmt, "ss", $email, $new_password);
        // mysqli_stmt_execute($stmt);
        // $message = "New account created. Check your email for login details.";

        echo '<script>alert("Invalid Email.")</script>';
        // exit;
    }

    // Send email
    try {
        $mail->isSMTP();
        $mail->Host = "smtp.gmail.com";
        $mail->Port = 587;
        $mail->SMTPSecure = "tls";
        $mail->SMTPAuth = true;
        $mail->isHTML(true);
        $mail->Username = "chittaranjan@dzinepixel.com";
        $mail->Password = "xumk mskp crsf cehv"; // Ensure to use a secure password
        $mail->setFrom("chittaranjan@dzinepixel.com", "NMIET");
        $mail->addAddress($email, "User");
        $mail->Subject = "Your Login Credentials";
        $mail->Body = "Hello,<br><br>Your login details are:<br>Email: $email<br>Password: $new_password<br><br>Thank you.";

        if ($mail->send()) {
            echo json_encode(array('success' => true, 'applicant_password' => $new_password, 'message' => $message));
        } else {
            echo json_encode(array('success' => false, 'message' => "Failed to send email" . mysqli_error($mysqli)));
        }
    } catch (Exception $e) {
        echo json_encode(array('success' => false, 'message' => "Email could not be sent. Mailer Error: " . $mail->ErrorInfo));
    }
} else if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"]) && $_POST["action"] === "userlogin") {
    $email = trim($_POST["user_name"]);
    $password = trim($_POST["user_password"]);

    if (empty($email) || empty($password)) {
        echo json_encode(["success" => false, "message" => "Both fields are required."]);
        exit;
    }

    // Check if user exists
    $check_query = "SELECT * FROM student_admission_form WHERE email_address = ? AND userpassword = ?";
    $stmt = mysqli_prepare($mysqli, $check_query);
    mysqli_stmt_bind_param($stmt, "ss", $email, $password);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result->num_rows > 0) {
        $user_data = mysqli_fetch_assoc($result);
        
        
        $_SESSION['user_unid'] = $user_data['id'];
        $_SESSION['user_fname'] = $user_data['first_name'];
        $_SESSION['user_email'] = $user_data['email_address'];
        echo json_encode(["success" => true, "message" => "Login successful!."]);
    } else {
        echo json_encode(["success" => false, "message" => "Invalid email or password."]);
    }
    // exit;
}
?>