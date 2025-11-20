<?php
require 'dashboard/connection.php';
//step-1
$prospectus_course = $_POST['prospectus_course'] ?? "";
$prospectus_session = $_POST['prospectus_session'] ?? "";
$prospectus_amount = $_POST['prospectus_amount'] ?? "";
$prospectus_program_type = $_POST['prospectus_program_type'] ?? "";
$prospectus_first_name = $_POST['prospectus_first_name'] ?? "";
$prospectus_middle_name = $_POST['prospectus_middle_name'] ?? "";
$prospectus_last_name = $_POST['prospectus_last_name'] ?? "";
$prospectus_emailid = $_POST['prospectus_emailid'] ?? "";
$prospectus_phone = $_POST['prospectus_phone'] ?? "";
$prospectus_photo_old = $_POST['prospectus_photo_old'] ?? "";
$prospectus_signature_old = $_POST['prospectus_signature_old'] ?? "";
$prospectus_gender = $_POST['prospectus_gender'] ?? "";
$prospectus_dob = $_POST['prospectus_dob'] ?? "";
$prospectus_aadhaar = $_POST['prospectus_aadhaar'] ?? "";
$prospectus_religion = $_POST['prospectus_religion'] ?? "";
$prospectus_category = $_POST['prospectus_category'] ?? "";
$prospectus_ph = $_POST['prospectus_ph'] ?? "";
$prospectus_nationality = $_POST['prospectus_nationality'] ?? "";
$blood_group = $_POST['blood_group'] ?? "";
$revert_by = $_POST['revert_by'] ?? "";
$applicant_insert_id = $_POST['applicant_insert_id'] ?? "";
//step-2
$prospectus_fathers_name = $_POST['prospectus_fathers_name'] ?? "";
$prospectus_father_profession = $_POST['prospectus_father_profession'] ?? "";
$prospectus_father_mobile = $_POST['prospectus_father_mobile'] ?? "";
$prospectus_father_dob = $_POST['prospectus_father_dob'] ?? "";
$prospectus_father_aadhaar = $_POST['prospectus_father_aadhaar'] ?? "";
$prospectus_father_income = $_POST['prospectus_father_income'] ?? "";
$prospectus_father_mail = $_POST['prospectus_father_mail'] ?? "";
$prospectus_mother_name = $_POST['prospectus_mother_name'] ?? "";
$prospectus_mother_profession = $_POST['prospectus_mother_profession'] ?? "";
$prospectus_mother_mobile = $_POST['prospectus_Mother_mobile'] ?? "";
$prospectus_mother_dob = $_POST['prospectus_mother_dob'] ?? "";
$prospectus_mother_aadhaar = $_POST['prospectus_mother_aadhaar'] ?? "";
$prospectus_mother_income = $_POST['prospectus_mother_income'] ?? "";
$prospectus_mother_mail = $_POST['prospectus_mother_mail'] ?? "";

//step-3

$prospectus_co = $_POST['prospectus_co'] ?? "";
$prospectus_postal_code = $_POST['prospectus_postal_code'] ?? "";
$prospectus_city = $_POST['prospectus_city'] ?? "";
$prospectus_locality = $_POST['prospectus_locality'] ?? "";
$prospectus_dist = $_POST['prospectus_dist'] ?? "";
$prospectus_state = $_POST['prospectus_state'] ?? "";
$prospectus_address = $_POST['prospectus_address'] ?? "";
$same_as_address = $_POST['same_as_address'] ?? "";
$prospectus_per_co = $_POST['prospectus_per_co'] ?? "";
$prospectusper_postal_code = $_POST['prospectusper_postal_code'] ?? "";
$prospectus_per_city = $_POST['prospectus_per_city'] ?? "";
$prospectus_per_locality = $_POST['prospectus_per_locality'] ?? "";
$prospectus_per_dist = $_POST['prospectus_per_dist'] ?? "";
$prospectus_per_state = $_POST['prospectus_per_state'] ?? "";
$prospectus_per_address = $_POST['prospectus_per_address'] ?? "";

$txnid = $_POST['txnid'] ?? "";
$amount_payment = $_POST['amount_payment'] ?? "";
$name_payment = $_POST['name_payment'] ?? "";
$email_payment = $_POST['email_payment'] ?? "";
$payment_phone = $_POST['payment_phone'] ?? "";

$action = $_POST['action'] ?? "";



if ($action === "step1") {
    if ((!empty($prospectus_dob)) && ($prospectus_dob != "")) {

        $dob = DateTime::createFromFormat('Y-m-d', $prospectus_dob);
        $doberrors = DateTime::getLastErrors();
        $today = new DateTime();

        // if (
        //     !$dob || ($doberrors && is_array($doberrors) &&
        //         (($doberrors['warning_count'] ?? 0) > 0 || ($doberrors['error_count'] ?? 0) > 0))
        // ) {
        //     echo json_encode(['success' => false, 'message' => 'Invalid Date of Birth']);
        //     exit;
        // }

        $age = $today->diff($dob)->y;
    }
    if (empty($prospectus_course)) {
        echo json_encode(['success' => false, 'message' => 'Select Course']);
        exit;
    } else if (empty($prospectus_program_type)) {
        echo json_encode(['success' => false, 'message' => 'Select Program Type']);
        exit;
    } else if (empty($prospectus_session)) {
        echo json_encode(['success' => false, 'message' => 'Enter Session Name']);
        exit;
    } else if (empty($prospectus_first_name)) {
        echo json_encode(['success' => false, 'message' => 'Enter First Name']);
        exit;
    } else if (!preg_match('/^[A-Za-z]+$/', $prospectus_first_name)) {
        echo json_encode(['success' => false, 'message' => 'Enter a valid First Name']);
        exit;
    } else if ((!empty($prospectus_middle_name)) && (!preg_match('/^[A-Za-z]+$/', $prospectus_middle_name))) {
        echo json_encode(['success' => false, 'message' => 'Enter a valid Middle Name']);
        exit;
    } else if (empty($prospectus_last_name)) {
        echo json_encode(['success' => false, 'message' => 'Enter Last Name']);
        exit;
    } else if (!preg_match('/^[A-Za-z]+$/', $prospectus_last_name)) {
        echo json_encode(['success' => false, 'message' => 'Enter a valid Last Name']);
        exit;
    } else if (empty($prospectus_emailid)) {
        echo json_encode(['success' => false, 'message' => 'Enter Email Id']);
        exit;
    } else if (!filter_var($prospectus_emailid, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid Email Format.']);
        exit;
    } else if (empty($prospectus_phone)) {
        echo json_encode(['success' => false, 'message' => 'Enter Phone Number']);
        exit;
    } else if (!preg_match('/^[0-9]{10}$/', $prospectus_phone)) {
        echo json_encode(['success' => false, 'message' => 'Invalid Phone Number.']);
        exit;
    } else if (empty($prospectus_gender)) {
        echo json_encode(['success' => false, 'message' => 'Select Your Gender']);
        exit;
    } else if (empty($prospectus_dob)) {
        echo json_encode(['success' => false, 'message' => 'Select Your Date of Birth']);
        exit;
    } else if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $prospectus_dob)) {
        echo json_encode(['success' => false, 'message' => 'Invalid Date Format. Use YYYY-MM-DD']);
        exit;
    } else if (!$dob) {
        echo json_encode(['success' => false, 'message' => 'Invalid Date of Birth']);
        exit;
    // } else if ($doberrors['warning_count'] > 0 || $doberrors['error_count'] > 0) {
    //     echo json_encode(['success' => false, 'message' => 'Invalid Date of Birth']);
    //     exit;
    } else if ($age < 18) {
        echo json_encode(['success' => false, 'message' => 'You must be at least 18 years old']);
        exit;
    } else if (empty($prospectus_aadhaar)) {
        echo json_encode(['success' => false, 'message' => 'Enter Aadhaar Number']);
        exit;
    } else if (!preg_match('/^\d{12}$/', $prospectus_aadhaar)) {
        echo json_encode(['success' => false, 'message' => 'Enter a valid 12-digit Aadhaar Number']);
        exit;
    } else if (empty($prospectus_religion)) {
        echo json_encode(['success' => false, 'message' => 'Select Your Religion']);
        exit;
    } else if (empty($prospectus_category)) {
        echo json_encode(['success' => false, 'message' => 'Select Your Caste Category']);
        exit;
    } else if (empty($prospectus_ph)) {
        echo json_encode(['success' => false, 'message' => 'Select Disabilities Status']);
        exit;
    } else if (empty($prospectus_nationality)) {
        echo json_encode(['success' => false, 'message' => 'Select Your Nationality']);
        exit;
    } else if ((empty($revert_by)) && (!preg_match('/^[A-Za-z]+$/', $revert_by))) {
        echo json_encode(['success' => false, 'message' => 'Enter a valid Referred Name']);
        exit;
    } else if (empty($blood_group)) {
        echo json_encode(['success' => false, 'message' => 'Select Your Blood Group']);
        exit;
    } else if ((empty($prospectus_photo_old)) && (!isset($_FILES['prospectus_photo']) || $_FILES['prospectus_photo']['error'] !== UPLOAD_ERR_OK)) {
        echo json_encode(['success' => false, 'message' => 'Upload a valid Profile photo']);
        exit;
    } else if ((empty($prospectus_signature_old)) && (!isset($_FILES['prospectus_signature']) || $_FILES['prospectus_signature']['error'] !== UPLOAD_ERR_OK)) {
        echo json_encode(['success' => false, 'message' => 'Upload a valid signature']);
        exit;
    } else {

        if ((empty($prospectus_photo_old)) && (is_uploaded_file($_FILES['prospectus_photo']['tmp_name']))) {
            $allowedImageExtensions = ['jpg', 'jpeg', 'png'];
            $allowedImageMimeTypes = ['image/jpeg', 'image/png'];
            $file = $_FILES["prospectus_photo"];
            $fileMimeType = mime_content_type($file['tmp_name']);

            $FileType = strtolower(pathinfo(basename($_FILES["prospectus_photo"]["name"]), PATHINFO_EXTENSION));
            $document_name = time() . "_" . basename($_FILES["prospectus_photo"]["name"]);
            $move_document = 'dashboard/registrationprofile/' . $document_name;

            if (!in_array($fileMimeType, $allowedImageMimeTypes)) {
                echo json_encode(['success' => false, 'message' => 'Upload a valid Image Type(jpg,jpeg,png)']);
                exit;
            } else if (!in_array($FileType, $allowedImageExtensions)) {
                echo json_encode(['success' => false, 'message' => 'Upload a valid Image Type(jpg,jpeg,png)']);
                exit;
            } else if ($file['size'] > 1048576) { // 1MB = 1048576 bytes
                echo json_encode(['success' => false, 'message' => 'Photo size must be less than 1MB']);
                exit;
            } elseif ($FileType == "jpg" || $FileType == "jpeg" || $FileType == "png") {
                $store_image = $document_name;
            }
            move_uploaded_file($_FILES['prospectus_photo']['tmp_name'], $move_document);
        } else {
            $store_image = $prospectus_signature_old;
        }



        if ((empty($prospectus_signature_old)) && (is_uploaded_file($_FILES['prospectus_signature']['tmp_name']))) {
            $allowedImageExtensionssig = ['jpg', 'jpeg', 'png'];
            $allowedImageMimeTypessig = ['image/jpeg', 'image/png'];
            $filesig = $_FILES["prospectus_signature"];
            $fileMimeTypesig = mime_content_type($filesig['tmp_name']);

            $FileTypesig = strtolower(pathinfo(basename($_FILES["prospectus_signature"]["name"]), PATHINFO_EXTENSION));
            $document_namesig = time() . "_" . basename($_FILES["prospectus_signature"]["name"]);
            $move_documentsig = 'dashboard/registrationsignature/' . $document_namesig;

            if (!in_array($fileMimeTypesig, $allowedImageMimeTypessig)) {
                echo json_encode(['success' => false, 'message' => 'Upload a valid Signature Type(jpg,jpeg,png)']);
                exit;
            } else if (!in_array($FileTypesig, $allowedImageExtensionssig)) {
                echo json_encode(['success' => false, 'message' => 'Upload a valid Signature Type(jpg,jpeg,png)']);
                exit;
            } else if ($filesig['size'] > 1048576) { // 1MB = 1048576 bytes
                echo json_encode(['success' => false, 'message' => 'Signature size must be less than 1MB']);
                exit;
            } elseif ($FileTypesig == "jpg" || $FileTypesig == "jpeg" || $FileTypesig == "png") {
                $store_imagesig = $document_namesig;
            }
            move_uploaded_file($_FILES['prospectus_signature']['tmp_name'], $move_documentsig);
        } else {
            $store_imagesig = $prospectus_signature_old;
        }

        // print_r($store_image . "". $store_imagesig);die;
        $sql = "UPDATE `student_admission_form` SET 
        `course_id` = ?, `program_type` = ?, `session_year` = ?, `course_amount` = ?,
        `first_name` = ?, `middle_name` = ?, `last_name` = ?, `email_address` = ?,
        `phone_number` = ?, `upload_photo` = ?, `upload_signature` = ?, `select_gender` = ?,
        `date_of_birth` = ?, `aadhaar_no` = ?, `select_religion` = ?, `select_category` = ?,
        `select_belongs_to_ph` = ?, `select_nationality` = ?, `blood_group` = ?, `refered_by` = ? 
        WHERE `id` = ?";

        $stmt = mysqli_prepare($mysqli, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                "ssssssssssssssssssssi",
                $prospectus_course,
                $prospectus_program_type,
                $prospectus_session,
                $prospectus_amount,
                $prospectus_first_name,
                $prospectus_middle_name,
                $prospectus_last_name,
                $prospectus_emailid,
                $prospectus_phone,
                $store_image,
                $store_imagesig,
                $prospectus_gender,
                $prospectus_dob,
                $prospectus_aadhaar,
                $prospectus_religion,
                $prospectus_category,
                $prospectus_ph,
                $prospectus_nationality,
                $blood_group,
                $revert_by,
                $applicant_insert_id
            );
            executeAndRespond($stmt);
        }
    }
} elseif ($action === "step2") {

    if ((!empty($prospectus_father_dob)) && ($prospectus_father_dob != "")) {
        $fatherdob = DateTime::createFromFormat('Y-m-d', $prospectus_father_dob);
        $fatherdoberrors = DateTime::getLastErrors();
        $fathertoday = new DateTime();
        $agelimit = $fathertoday->diff($fatherdob)->y;
    }

    if ((!empty($prospectus_mother_dob)) && ($prospectus_mother_dob != "")) {

        $motherdob = DateTime::createFromFormat('Y-m-d', $prospectus_mother_dob);
        $motherdoberrors = DateTime::getLastErrors();
        $mothertoday = new DateTime();
        $agelim = $mothertoday->diff($motherdob)->y;

    }

    if (empty($prospectus_fathers_name)) {
        echo json_encode(['success' => false, 'message' => 'Enter Father Name']);
        exit;
    } else if (!preg_match('/^[A-Za-z]+(?: [A-Za-z]+)*$/', $prospectus_fathers_name)) {
        echo json_encode(['success' => false, 'message' => 'Enter a valid Father Name']);
        exit;
    } else if (empty($prospectus_father_profession)) {
        echo json_encode(['success' => false, 'message' => 'Enter Father Profession']);
        exit;
    } else if (empty($prospectus_father_mobile)) {
        echo json_encode(['success' => false, 'message' => 'Enter Father Phone Number']);
        exit;
    } else if (!preg_match('/^[0-9]{10}$/', $prospectus_father_mobile)) {
        echo json_encode(['success' => false, 'message' => 'Invalid Phone Number.']);
        exit;
    } else if (empty($prospectus_father_dob)) {
        echo json_encode(['success' => false, 'message' => 'Select Father Date of Birth']);
        exit;
    } else if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $prospectus_father_dob)) {
        echo json_encode(['success' => false, 'message' => 'Invalid Date Format. Use YYYY-MM-DD']);
        exit;
    } else if (!$fatherdob) {
        echo json_encode(['success' => false, 'message' => 'Invalid Date']);
        exit;
    // } else if ($fatherdoberrors['warning_count'] > 0 || $fatherdoberrors['error_count'] > 0) {
    //     echo json_encode(['success' => false, 'message' => 'Invalid Date']);
    //     exit;
    } else if ($agelimit < 35) {
        echo json_encode(['success' => false, 'message' => 'Father/Mother must be at least 35 years old']);
        exit;
    } else if (empty($prospectus_father_aadhaar)) {
        echo json_encode(['success' => false, 'message' => 'Enter Father Aadhaar Number']);
        exit;
    } else if (!preg_match('/^\d{12}$/', $prospectus_father_aadhaar)) {
        echo json_encode(['success' => false, 'message' => 'Enter a valid 12-digit Aadhaar Number']);
        exit;
    } else if (empty($prospectus_father_income)) {
        echo json_encode(['success' => false, 'message' => 'Enter Your Father Annual Income']);
        exit;
    } else if (!preg_match('/^[0-9]+$/', $prospectus_father_income)) {
        echo json_encode(['success' => false, 'message' => 'Enter Only Numeric value']);
        exit;
    } else if (empty($prospectus_father_mail)) {
        echo json_encode(['success' => false, 'message' => 'Enter Father Email Id']);
        exit;
    } else if (!filter_var($prospectus_father_mail, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid Email Format.']);
        exit;
    } else if (empty($prospectus_mother_name)) {
        echo json_encode(['success' => false, 'message' => 'Enter Mother Name']);
        exit;
    } else if (!preg_match('/^[A-Za-z]+(?: [A-Za-z]+)*$/', $prospectus_mother_name)) {
        echo json_encode(['success' => false, 'message' => 'Enter a valid Mother Name']);
        exit;
    } else if (empty($prospectus_mother_profession)) {
        echo json_encode(['success' => false, 'message' => 'Enter Mother Profession']);
        exit;
    } else if (empty($prospectus_mother_mobile)) {
        echo json_encode(['success' => false, 'message' => 'Enter Mother Phone Number']);
        exit;
    } else if (!preg_match('/^[0-9]{10}$/', $prospectus_mother_mobile)) {
        echo json_encode(['success' => false, 'message' => 'Invalid Phone Number.']);
        exit;
    } else if (empty($prospectus_mother_dob)) {
        echo json_encode(['success' => false, 'message' => 'Select Mother Date of Birth']);
        exit;
    } else if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $prospectus_mother_dob)) {
        echo json_encode(['success' => false, 'message' => 'Invalid Date Format. Use YYYY-MM-DD']);
        exit;
    } else if (!$motherdob) {
        echo json_encode(['success' => false, 'message' => 'Invalid Date']);
        exit;
    // } else if ($motherdoberrors['warning_count'] > 0 || $motherdoberrors['error_count'] > 0) {
    //     echo json_encode(['success' => false, 'message' => 'Invalid Date']);
    //     exit;
    } else if ($agelim < 33) {
        echo json_encode(['success' => false, 'message' => 'You must be at least 33 years old']);
        exit;
    } else if (empty($prospectus_mother_aadhaar)) {
        echo json_encode(['success' => false, 'message' => 'Enter Mother Aadhaar Number']);
        exit;
    } else if (!preg_match('/^\d{12}$/', $prospectus_mother_aadhaar)) {
        echo json_encode(['success' => false, 'message' => 'Enter a valid 12-digit Aadhaar Number']);
        exit;
    } else if (empty($prospectus_mother_income)) {
        echo json_encode(['success' => false, 'message' => 'Enter Your Mother Annual Income']);
        exit;
    } else if (empty($prospectus_mother_mail)) {
        echo json_encode(['success' => false, 'message' => 'Enter Mother Email Id']);
        exit;
    } else if (!filter_var($prospectus_mother_mail, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid Email Format.']);
    } else {
        $sql = "UPDATE `student_admission_form` SET 
        `father_name` = ?, `father_profession` = ?, `father_phone_no` = ?, `father_dob` = ?,
        `father_aadhaar_no` = ?, `father_annual_income` = ?, `father_mail_id` = ?,
        `mother_name` = ?, `mother_profession` = ?, `mother_phone_no` = ?,
        `mother_dob` = ?, `mother_aadhaar_no` = ?, `mother_annual_income` = ?, `mother_mail_id` = ? 
        WHERE `id` = ?";

        $stmt = mysqli_prepare($mysqli, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                "ssssssssssssssi",
                $prospectus_fathers_name,
                $prospectus_father_profession,
                $prospectus_father_mobile,
                $prospectus_father_dob,
                $prospectus_father_aadhaar,
                $prospectus_father_income,
                $prospectus_father_mail,
                $prospectus_mother_name,
                $prospectus_mother_profession,
                $prospectus_mother_mobile,
                $prospectus_mother_dob,
                $prospectus_mother_aadhaar,
                $prospectus_mother_income,
                $prospectus_mother_mail,
                $applicant_insert_id
            );

            executeAndRespond($stmt);
        }
    }
} else if ($action === "step3") {

    // if (empty($prospectus_co)) {
    //     echo json_encode(['success' => false, 'message' => 'Enter Father Name']);
    //     exit;
    // } else if (!preg_match('/^[A-Za-z]+(?: [A-Za-z]+)*$/', $prospectus_co)) {
    //     echo json_encode(['success' => false, 'message' => 'Enter a valid Father Name']);
    //     exit;
    // } else 
    if (empty($prospectus_postal_code)) {
        echo json_encode(['success' => false, 'message' => 'Enter Your Postal Code']);
        exit;
    } else if (!preg_match('/^\d{6}$/', $prospectus_postal_code)) {
        echo json_encode(['success' => false, 'message' => 'Enter a valid 6-digit Postal Number']);
        exit;
    } else if (empty($prospectus_city)) {
        echo json_encode(['success' => false, 'message' => 'Enter Your City']);
        exit;
    } else if (empty($prospectus_locality)) {
        echo json_encode(['success' => false, 'message' => 'Enter Your Locality']);
        exit;
    } else if (empty($prospectus_dist)) {
        echo json_encode(['success' => false, 'message' => 'Enter Your Dist']);
        exit;
    } else if (empty($prospectus_state)) {
        echo json_encode(['success' => false, 'message' => 'Enter Your State']);
        exit;
    } else if (empty($prospectus_address)) {
        echo json_encode(['success' => false, 'message' => 'Enter Your Address']);

    } else {
        $sql = "UPDATE `student_admission_form` SET 
        `per_c_o` = ?, `per_postal_code` = ?, `per_city` = ?, `per_locality` = ?,
        `per_district` = ?, `per_state` = ?, `per_address` = ?, `same_as_address` = ?,
        `pre_c_o` = ?, `pre_postal_code` = ?, `pre_city` = ?, `pre_locality` = ?,
        `pre_district` = ?, `pre_state` = ?, `pre_address` = ? 
        WHERE `id` = ?";
        $stmt = mysqli_prepare($mysqli, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                "sssssssssssssssi",
                $prospectus_co,
                $prospectus_postal_code,
                $prospectus_city,
                $prospectus_locality,
                $prospectus_dist,
                $prospectus_state,
                $prospectus_address,
                $same_as_address,
                $prospectus_per_co,
                $prospectusper_postal_code,
                $prospectus_per_city,
                $prospectus_per_locality,
                $prospectus_per_dist,
                $prospectus_per_state,
                $prospectus_per_address,
                $applicant_insert_id
            );
            executeAndRespond($stmt);
        }
    }
} else if ($action === "step4") {
    $applicant_insert_id = $_POST['applicant_insert_id'] ?? "";

    if (!isset($_POST['education']) || empty($_POST['education'])) {
        echo json_encode(["success" => false, "message" => "Education details are required."]);
        exit;
    }

    // Step 1: Fetch all existing exam_names for this applicant in one query
    $existing_exams = [];
    $result = mysqli_query($mysqli, "SELECT exam_name FROM user_education WHERE applicant_id = $applicant_insert_id");
    while ($row = mysqli_fetch_assoc($result)) {
        $existing_exams[] = $row['exam_name'];
    }

    $responses = [];

    foreach ($_POST['education'] as $index => $edu) {
        $name = trim($edu['name'] ?? "");
        $year = trim($edu['year'] ?? "");
        $board = trim($edu['board'] ?? "");
        $secured_mark = trim($edu['secured_mark'] ?? "");
        $max_mark = trim($edu['max_mark'] ?? "");
        $percentage = trim($edu['percentage'] ?? "");
        $document_name = "";

        // Step 2: Skip if exam name already exists
        if (in_array($name, $existing_exams)) {
            // $responses[] = ["success" => false, "message" => "Duplicate exam name '$name' skipped."];
            continue;
        }

        // File Upload
        if (!empty($_FILES['education']['name'][$index]['document'])) {
            $file = $_FILES['education']['name'][$index]['document'];
            $tmp_name = $_FILES['education']['tmp_name'][$index]['document'];
            $document_name = time() . "_" . basename($file);
            move_uploaded_file($tmp_name, "dashboard/applicantdocument/" . $document_name);
        }

        // Insert new exam_name
        $sql = "INSERT INTO user_education (applicant_id, exam_name, year_of_passing, board_university, secured_mark, max_mark, percentage, document) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($mysqli, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "isssssss", $applicant_insert_id, $name, $year, $board, $secured_mark, $max_mark, $percentage, $document_name);
            $responses[] = executeAndRespond2($stmt);
        } else {
            $responses[] = ["success" => false, "message" => "Insert failed for '$name'."];
        }
    }

    $all_success = array_reduce($responses, fn($carry, $item) => $carry && $item["success"], true);

    echo json_encode([
        "success" => $all_success,
        "responses" => $responses
    ]);
    exit;
} else if ($action === "education" && $_SERVER["REQUEST_METHOD"] === "POST") {
    $applicant_insert_id = $_POST['applicant_insert_id'] ?? "";
    if (!isset($_POST['education']) || empty($_POST['education'])) {
        echo json_encode(["success" => false, "message" => "Education details are required."]);
        exit;
    }

    $responses = [];
    $validExams = ["10th", "12th"]; // Only allow 10th & 12th

    foreach ($_POST['education'] as $index => $edu) {
        $name = $edu['name'] ?? "";
        $year = $edu['year'] ?? "";
        $board = $edu['board'] ?? "";
        $secured_mark = $edu['secured_mark'] ?? "";
        $max_mark = $edu['max_mark'] ?? "";
        $percentage = $edu['percentage'] ?? "";
        $document_name = "";

        // Validate required fields
        if (($name == '10th' || $name == '12th') && (empty($name) || !in_array($name, $validExams))) {
            echo json_encode(["success" => false, "message" => "Only 10th and 12th education details are required."]);
            exit;
        }

        if (empty($year) || !preg_match('/^\d{4}$/', $year)) {
            echo json_encode(["success" => false, "message" => "Enter a valid 4-digit year of passing."]);
            exit;
        }

        if (empty($board)) {
            echo json_encode(["success" => false, "message" => "Enter board/university name."]);
            exit;
        }

        if (!is_numeric($secured_mark) || $secured_mark < 0 || !is_numeric($max_mark) || $max_mark <= 0) {
            echo json_encode(["success" => false, "message" => "Marks should be valid positive numbers."]);
            exit;
        }

        if (!is_numeric($percentage) || $percentage < 0 || $percentage > 100) {
            echo json_encode(["success" => false, "message" => "Percentage should be between 0 and 100."]);
            exit;
        }

        // File Upload Handling
        if (isset($_FILES['education']['name'][$index]['document']) && !empty($_FILES['education']['name'][$index]['document'])) {
            $file = $_FILES['education']['name'][$index]['document'];
            $tmp_name = $_FILES['education']['tmp_name'][$index]['document'];
            $file_ext = pathinfo($file, PATHINFO_EXTENSION);
            $allowed_ext = ['pdf', 'jpg', 'jpeg', 'png'];

            if (!in_array(strtolower($file_ext), $allowed_ext)) {
                echo json_encode(["success" => false, "message" => "Only PDF, JPG, JPEG, and PNG files are allowed."]);
                exit;
            }
        }
    }
    echo json_encode(["success" => true]);
    exit;
} else if (isset($_POST['action']) && $action == 'payOrder') {
    header('Access-Control-Allow-Origin:*');
    header('Access-Control-Allow-Methods:POST,GET,PUT,PATCH,DELETE');
    header("Content-Type: application/json");
    header("Accept: application/json");
    header('Access-Control-Allow-Headers:Access-Control-Allow-Origin,Access-Control-Allow-Methods,Content-Type');

    $razorpay_mode = 'test';

    $razorpay_test_key = 'rzp_test_7HWJlu3kXF1BXv'; //Your Test Key
    $razorpay_test_secret_key = 'G9zsggOTXaoCM8GFs5G6vsw4'; //Your Test Secret Key

    $razorpay_live_key = 'Your_Live_Key';
    $razorpay_live_secret_key = 'Your_Live_Secret_Key';

    if ($razorpay_mode == 'test') {

        $razorpay_key = $razorpay_test_key;

        $authAPIkey = "Basic " . base64_encode($razorpay_test_key . ":" . $razorpay_test_secret_key);

    } else {

        $authAPIkey = "Basic " . base64_encode($razorpay_live_key . ":" . $razorpay_live_secret_key);
        $razorpay_key = $razorpay_live_key;

    }

    // Set transaction details
    $order_id = uniqid();

    $billing_name = $_POST['billing_name'];
    $billing_mobile = $_POST['billing_mobile'];
    $billing_email = $_POST['billing_email'];


    $paymentOption = 'netbanking';
    $payAmount = $_POST['payAmount'];

    $note = "Payment of amount Rs. " . $payAmount;

    $postdata = array(
        "amount" => $payAmount * 100,
        "currency" => "INR",
        "receipt" => $note,
        "notes" => array(
            "notes_key_1" => $note,
            "notes_key_2" => ""
        )
    );
    $curl = curl_init();

    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://api.razorpay.com/v1/orders',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode($postdata),
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json',
            'Authorization: ' . $authAPIkey
        ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    $orderRes = json_decode($response);

    if (isset($orderRes->id)) {

        $rpay_order_id = $orderRes->id;

        $dataArr = array(
            'amount' => $payAmount,
            'description' => "Pay bill of Rs. " . $payAmount,
            'rpay_order_id' => $rpay_order_id,
            'name' => $billing_name,
            'email' => $billing_email,
            'mobile' => $billing_mobile
        );
        echo json_encode(['res' => 'success', 'order_number' => $order_id, 'userData' => $dataArr, 'razorpay_key' => $razorpay_key]);
        exit;
    } else {
        echo json_encode(['res' => 'error', 'order_id' => $order_id, 'info' => 'Error with payment']);
        exit;
    }
} else if ($action === "final_txn") {

    $sql = "INSERT INTO transaction_table (`applicant_id`, `txnid`, `amount_payment`, `name_payment`, `email_payment`, `payment_phone`) 
                VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($mysqli, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssssss", $applicant_id, $txnid, $amount_payment, $name_payment, $email_payment, $payment_phone);
        executeAndRespond($stmt);
    }
}

function executeAndRespond($stmt)
{
    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => "Query failed: " . mysqli_stmt_error($stmt)]);
    }
    mysqli_stmt_close($stmt);
}

function executeAndRespond2($stmt)
{
    if ($stmt) {
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            return ["success" => true];
        } else {
            return ["success" => false, "message" => "Database execution failed."];
        }
    } else {
        return ["success" => false, "message" => "Database statement preparation failed."];
    }
}

