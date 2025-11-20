<?php

// ================= SESSION & DEPENDENCIES =================
session_start();
include '../emailcon/smtp/PHPMailerAutoload.php';
$mail = new PHPMailer(true);
require 'connection.php';

// ==========================================================
// STATUS UPDATE USER (EMAIL + PASSWORD CREATION)
// ==========================================================
if ((isset($_POST['page'])) && ($_POST['page'] === 'status_update_usr') && ($_POST['status_val'] == 1)) {
    $ststusid = intval($_POST['id']);
    $statusval = $_POST['status_val'];
    $email_address = $_POST['email_address'];
    $course = $_POST['course_id'];
    $branch = $_POST['branch_id'];
    $applicnt_name = $_POST['applicnt_name'];
    $phone_number = $_POST['phone_number'];


    $sql = "UPDATE cr_callback SET app_status = ? WHERE id = ?";
    $stmt = mysqli_prepare($mysqli, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "si", $statusval, $ststusid);
        if (mysqli_stmt_execute($stmt)) {

            // Generate random password
            $new_password = substr(str_shuffle("abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789"), 0, 6);

            $insert_query = "INSERT INTO student_admission_form (email_address, userpassword, course_id, program_type) VALUES (?, ?, ?, ?)";
            $stmt2 = mysqli_prepare($mysqli, $insert_query);
            mysqli_stmt_bind_param($stmt2, "ssss", $email_address, $new_password, $course, $branch);

            if (mysqli_stmt_execute($stmt2)) {
                $inserted_id = mysqli_insert_id($mysqli);

                try {
                    // ========== EMAIL CONFIGURATION ==========
                    $mail->isSMTP();
                    $mail->Host = "smtp.gmail.com";
                    $mail->Port = 587;
                    $mail->SMTPSecure = "tls";
                    $mail->SMTPAuth = true;
                    $mail->isHTML(true);
                    $mail->Username = "chittaranjan@dzinepixel.com";
                    $mail->Password = "xumk mskp crsf cehv";
                    $mail->setFrom("chittaranjan@dzinepixel.com", "CGU");
                    $mail->addAddress($email_address, "User");
                    $mail->Subject = "Your Login Credentials";
                    $mail->Body = "
                        Hello,<br><br>
                        Your login details are:<br>
                        <strong>Email:</strong> $email_address<br>
                        <strong>Password:</strong> $new_password<br><br>
                        Registration Link: 
                        <a href='https://staging.dzinepixel.com/cgu-registration/student-login.php' class='btn btn-info'>Register</a><br><br>
                        Thank you.
                    ";

                    if ($mail->send()) {
                        echo "success";
                    } else {
                        // If email fails, rollback data
                        $delete_query = "DELETE FROM student_admission_form WHERE id = ?";
                        $stmt3 = mysqli_prepare($mysqli, $delete_query);
                        mysqli_stmt_bind_param($stmt3, "i", $inserted_id);
                        mysqli_stmt_execute($stmt3);

                        $sql = "UPDATE cr_callback SET app_status = 0 WHERE id = ?";
                        $stmt = mysqli_prepare($mysqli, $sql);
                        mysqli_stmt_bind_param($stmt, "i", $ststusid);
                        mysqli_stmt_execute($stmt);

                        echo json_encode(['success' => false, 'message' => "Failed to send email"]);
                    }
                } catch (Exception $e) {
                    // Rollback if PHPMailer error occurs
                    $delete_query = "DELETE FROM student_admission_form WHERE id = ?";
                    $stmt3 = mysqli_prepare($mysqli, $delete_query);
                    mysqli_stmt_bind_param($stmt3, "i", $inserted_id);
                    mysqli_stmt_execute($stmt3);

                    $sql = "UPDATE cr_callback SET app_status = 0 WHERE id = ?";
                    $stmt = mysqli_prepare($mysqli, $sql);
                    mysqli_stmt_bind_param($stmt, "i", $ststusid);
                    mysqli_stmt_execute($stmt);

                    echo json_encode(['success' => false, 'message' => "Email could not be sent. Mailer Error: " . $mail->ErrorInfo]);
                }
            }
        } else {
            echo "error";
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "error";
    }

    mysqli_close($mysqli);
}
?>
