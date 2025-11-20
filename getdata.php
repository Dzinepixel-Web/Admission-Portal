<?php
session_start();
require 'dashboard/connection.php';
// ----------------------
// ACTION HANDLER
// ----------------------
if (isset($_REQUEST["action_type"])) {

    $action_type = $_REQUEST["action_type"];

    // ==================================================
    // 1. COURSE TYPE LIST
    // ==================================================
    if ($action_type === 'course_type_list') {

        $course_type = $_GET["course_type"] ?? "";

        $stmt = $mysqli->prepare("SELECT * FROM cr_branch WHERE status = 1 AND course_id = ?");
        $stmt->bind_param('s', $course_type);
        $stmt->execute();
        $result = $stmt->get_result();

        $output = $result->fetch_all(MYSQLI_ASSOC);
        echo json_encode(['success' => true, 'data' => $output]);

        $stmt->close();
    }

    // ==================================================
    // 2. COUNTRY TYPE LIST
    // ==================================================
    else if ($action_type === 'country_type_list') {

        $country_type = $_GET["country_type"] ?? "";

        $stmt = $mysqli->prepare("SELECT * FROM cr_state WHERE country_id = ?");
        $stmt->bind_param('s', $country_type);
        $stmt->execute();
        $result = $stmt->get_result();

        $output = $result->fetch_all(MYSQLI_ASSOC);
        echo json_encode(['success' => true, 'data' => $output]);

        $stmt->close();
    }

    // ==================================================
    // 3. COUNTRY CODE LIST
    // ==================================================
    else if ($action_type === 'country_code_list') {

        $country_id = $_GET["country_id"] ?? "";

        $stmt = $mysqli->prepare("SELECT * FROM cr_country WHERE id = ?");
        $stmt->bind_param('i', $country_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $output = $result->fetch_all(MYSQLI_ASSOC);
        echo json_encode(['success' => true, 'data' => $output]);

        $stmt->close();
    }

    // ==================================================
    // 4. CREATE RECORD
    // ==================================================
    else if ($action_type === 'create_record') {

        // ----------------------
        // HELPER FUNCTION
        // ----------------------
        function generateRandomPassword($length = 8)
        {
            $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
            $password = '';
            for ($i = 0; $i < $length; $i++) {
                $password .= $characters[random_int(0, strlen($characters) - 1)];
            }
            return $password;
        }

        // ----------------------
        // SANITIZE INPUTS
        // ----------------------
        $applicant_name     = trim($_POST["applicant_name"] ?? "");
        $applicant_email_id = trim($_POST["applicant_email_id"] ?? "");
        $applicant_country  = trim($_POST["applicant_country"] ?? "");
        $applicant_phone_no = trim($_POST["applicant_phone_no"] ?? "");
        $applicant_course   = trim($_POST["applicant_course"] ?? "");
        $applicant_state    = trim($_POST["applicant_state"] ?? "0");
        $course_branch      = trim($_POST["course_branch"] ?? "0");
        $captcha_input      = $_POST["captcha_input"];
        $captcha_code       = $_SESSION['captcha_code'] ?? "";

        // print_r($captcha_input);
        // print_r("|");
        // print_r($captcha_code);
        // ----------------------
        // VALIDATIONS
        // ----------------------
        if ($applicant_name === "" || strlen($applicant_name) < 3) {
            echo json_encode(['success' => false, 'message' => "Please enter a valid applicant name."]);
            exit;
        }

        if (!filter_var($applicant_email_id, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => "Please enter a valid email address."]);
            exit;
        }

        if (!preg_match('/^[0-9]{7,15}$/', $applicant_phone_no)) {
            echo json_encode(['success' => false, 'message' => "Please enter a valid phone number (7–15 digits)."]);
            exit;
        }

        if ($captcha_code != $captcha_input) {
            echo json_encode(['success' => false, 'message' => "Invalid Captcha, please try again."]);
            exit;
        }

        // ----------------------
        // EMAIL DUPLICATE CHECK
        // ----------------------
        $check_sql = "SELECT COUNT(*) FROM cr_callback WHERE applicant_email_id = ?";
        $check_stmt = $mysqli->prepare($check_sql);

        if ($check_stmt) {
            $check_stmt->bind_param("s", $applicant_email_id);
            $check_stmt->execute();
            $check_stmt->bind_result($email_count);
            $check_stmt->fetch();
            $check_stmt->close();

            if ($email_count > 0) {
                echo json_encode(['success' => false, 'message' => "You are already registered for the inquiry."]);
                exit;
            }

            // ----------------------
            // INSERT RECORD
            // ----------------------
            $randomPassword = generateRandomPassword(6);
            $insert_sql = "INSERT INTO cr_callback 
                (applicant_name, applicant_email_id, applicant_country, applicant_phone_no, applicant_course, applicant_state, course_branch, logpassword)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $mysqli->prepare($insert_sql);
            if ($stmt) {
                $stmt->bind_param(
                    "ssssssss",
                    $applicant_name,
                    $applicant_email_id,
                    $applicant_country,
                    $applicant_phone_no,
                    $applicant_course,
                    $applicant_state,
                    $course_branch,
                    $randomPassword
                );

                if ($stmt->execute()) {
                    echo json_encode(['success' => true, 'message' => "Record successfully created."]);
                } else {
                    echo json_encode(['success' => false, 'message' => "Failed to save record.", 'error' => $stmt->error]);
                }
                $stmt->close();
            } else {
                echo json_encode(['success' => false, 'message' => "Failed to prepare insert statement.", 'error' => $mysqli->error]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => "Failed to prepare email check statement.", 'error' => $mysqli->error]);
        }
    }

    // ==================================================
    // INVALID ACTION TYPE
    // ==================================================
    else {
        echo json_encode(['success' => false, 'message' => "Invalid action type."]);
    }
}

// ----------------------
// CLOSE CONNECTION
// ----------------------
$mysqli->close();
?>
