<?php

session_start();
if (!isset($_SESSION['user_unid'])) {
    header('location: student-login.php');
}
require 'dashboard/connection.php';
$check_query = "SELECT * FROM student_admission_form WHERE email_address = ? AND id = ?";
$stmt = mysqli_prepare($mysqli, $check_query);

if ($stmt) {
    // Bind parameters correctly
    mysqli_stmt_bind_param($stmt, "si", $_SESSION['user_email'], $_SESSION['user_unid']); // 's' for string, 'i' for integer
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && $result->num_rows > 0) {
        $user_data = mysqli_fetch_assoc($result);
        // print_r($user_data);
    } else {
        echo "No user found.";
    }
    mysqli_stmt_close($stmt);
} else {
    echo "Query preparation failed: " . mysqli_error($mysqli);
}


/**
 * The template for displaying all pages.
 * Template Name:Admission NewVersion Page
 * @package accesspress_parallax
 */
// include "header-admission.php";

?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<!-- Font Awesome Free — latest version -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />
<!-- <script src="https://nmiet.ac.in/dashboard/assets/js/sweetalerts.init.js"></script> -->

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<style>
    section.career {
        padding: 60px 0;
        position: relative;
        background: #eeeeeef2;
    }

    section.career form {
        background-color: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 0 5px 0 #d4d4d4;
        position: relative;
    }

    .step-container {
        text-align: center;
        width: 100%;
    }


    .step-line {
        position: absolute;
        top: 16px;
        left: 50px;
        height: calc(100% - 100px);
        height: 100%;
        background-color: #007bff;
        z-index: -1;
    }

    #multi-step-form {
        overflow-x: hidden;
    }

    .step-btn {
        background: #ffffff;
        padding: 5px 15px;
        border-radius: 5px;
        border: 2px solid #094ba2;
        margin-bottom: 60px;
    }

    .progress {
        --bs-progress-bg: #cfcfcf;

    }

    /* Hide all steps by default */
    #multi-step-form .step {
        display: none;
    }

    /* Show only the first step initially */
    #multi-step-form .step-1 {
        display: block;
    }

    .step-btn.active {
        background: #094ba2;
        color: #fff;
    }

    .form-control {
        border-color: #adadad;
    }

    .form-group {
        margin-bottom: 10px;
    }
</style>
<section class="career">
    <div class="container mt-4">
        <div class="row justify-content-end">
            <div class="col-md-2 mb-3">
                <a href="logout-user.php" class="btn btn-sm btn-danger w-100">Logout</a>
            </div>
        </div>
        <div class="row">
            <!-- <div class="col-md-2 position-relative">
                <div class="progress" style="width: 5px; height: 230px; margin: auto;">
                    <div class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0"
                        aria-valuemax="100"></div>
                </div>
                <div class="step-container position-absolute top-0 start-0">
                    <div class="step-btn active" onclick="displayStep(1)" id="left-click-one">Fill Form</div>
                    <div class="step-btn" onclick="displayStep(2)" id="left-click-two">Pay the Amount</div>
                    <div class="step-btn" onclick="displayStep(3)" id="left-click-three">Check and Confirm</div>
                    <div class="step-btn" onclick="displayStep(4)">Finish</div>
                </div>
            </div> -->
            <div class="col-lg-12">


                <form id="multi-step-form" method="post">
                    <input readonly="" type="hidden" id="applicant_insert_id" name="applicant_insert_id"
                        class="form-control" value="<?php echo $user_data['id'] ?? ''; ?>">
                    <div class="step step-1">
                        <!-- Step 1 form fields here -->
                        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="pills-personal-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-personal" type="button" role="tab"
                                    aria-controls="pills-personal" aria-selected="true">Personal Information</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-parents-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-parents" type="button" role="tab"
                                    aria-controls="pills-parents" aria-selected="false">Parent's
                                    Information</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-address-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-address" type="button" role="tab"
                                    aria-controls="pills-address" aria-selected="false">Address</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-education-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-education" type="button" role="tab"
                                    aria-controls="pills-education" aria-selected="false">Educational
                                    Qualification</button>
                            </li>

                        </ul>
                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-personal" role="tabpanel"
                                aria-labelledby="pills-personal-tab">
                                <div class="  mb-3">
                                    <div class="row">
                                        <div class=" bg-dark p-2 mb-4">
                                            <h5 class="-title   text-white">1. Program Details </h5>
                                        </div>
                                        <div class="form-group col-md-6 col-lg-3 ">
                                            <label for="">Select Course <span class="text-danger"> * </span> </label>
                                            <select id="prospectus_course" name="prospectus_course"
                                                class="form-control">
                                                <option value="" disabled=""> Select Course </option>

                                                <?php
                                                $query1 = "SELECT * FROM cr_course;";
                                                $result1 = $mysqli->query($query1);
                                                if ($result1) {
                                                    while ($row1 = $result1->fetch_assoc()) {
                                                        ?>

                                                        <option value="<?php echo $row1['id']; ?>" <?php echo ($user_data['course_id'] == $row1['id']) ? 'selected' : ''; ?>>
                                                            <?php echo $row1['name']; ?>
                                                        </option>

                                                        <?php
                                                    }
                                                }

                                                ?>


                                            </select>
                                        </div>
                                        <div class="form-group col-md-6 col-lg-3">
                                            <label for="">Program Type <span class="text-danger">*</span> </label>

                                            <select name="prospectus_program_type" id="prospectus_program_type"
                                                class="form-control">
                                                <option value="">Select Program</option>


                                                <?php
                                                $query2 = "SELECT * FROM cr_branch WHERE status=1 and course_id = " . $user_data['course_id'];
                                                $result2 = $mysqli->query($query2);
                                                if ($result2) {
                                                    print_r($result2);
                                                    while ($row2 = $result2->fetch_assoc()) {
                                                        ?>
                                                        <option value="<?php echo $row2['id']; ?>" <?php echo ($user_data['program_type'] == $row2['id']) ? 'selected' : ''; ?>>
                                                            <?php echo $row2['name']; ?>
                                                        </option>

                                                        <?php
                                                    }
                                                }

                                                ?>

                                            </select>
                                        </div>
                                        <div class="form-group col-md-6 col-lg-3">
                                            <label for="">Session <span class="text-danger">*</span> </label>
                                            <input readonly="" id="prospectus_session" name="prospectus_session"
                                                class="form-control" value="2025-2029" placeholder="">
                                        </div>
                                        <div class="form-group col-md-6 col-lg-3">
                                            <!-- <label for="">Amount <span class="text-danger">*</span></label>
                                            <input readonly="" id="prospectus_amount" name="prospectus_amount"
                                                class="form-control"
                                                value="<?php //echo $user_data['course_amount'] ?? ''; ?>" placeholder=""> -->
                                        </div>


                                    </div>
                                </div>
                                <div class=" mb-3">
                                    <div class="row">
                                        <div class=" bg-dark p-2 mb-4">
                                            <h5 class="card-title   text-white">2. Personal Details
                                            </h5>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="">First Name <span class="text-danger">*</span></label>
                                            <input id="prospectus_first_name" name="prospectus_first_name"
                                                class="form-control" placeholder="Enter First Name" type="text"
                                                value="<?php echo $user_data['first_name'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Middle Name</label>
                                            <input id="prospectus_middle_name" name="prospectus_middle_name"
                                                class="form-control" placeholder="Enter Middle Name" type="text"
                                                value="<?php echo $user_data['middle_name'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Last Name <span class="text-danger">*</span></label>
                                            <input id="prospectus_last_name" name="prospectus_last_name"
                                                class="form-control" placeholder="Enter Last Name" type="text"
                                                value="<?php echo $user_data['last_name'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Email Address <span class="text-danger">*</span></label>
                                            <input id="prospectus_emailid" name="prospectus_emailid"
                                                class="form-control" placeholder="Enter Email" type="email"
                                                value="<?php echo $user_data['email_address'] ?? ''; ?>">
                                            <small class="form-text text-muted">We'll never share your email with
                                                anyone
                                                else.</small>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Phone Number <span class="text-danger">*</span></label>
                                            <input id="prospectus_phone" name="prospectus_phone"
                                                onkeyup="check_number(this.value)" class="form-control"
                                                placeholder="Enter Phone Number" type="text" maxlength="10"
                                                minlength="10" value="<?php echo $user_data['phone_number'] ?? ''; ?>">
                                            <small id="prospectus_phone_err" class="form-text text-muted text-success">
                                            </small>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Upload Photo</label>
                                            <input type="hidden" id="prospectus_photo_old" name="prospectus_photo_old"
                                                value="<?php echo $user_data['upload_photo'] ?? ''; ?>">
                                            <input type="file" id="prospectus_photo" name="prospectus_photo"
                                                class="form-control">
                                            <small class="form-text text-muted">Only .jpg/.png/.jpeg are
                                                allowed and Less then 1mb.</small>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Upload Signature</label>
                                            <input type="hidden" id="prospectus_signature_old"
                                                name="prospectus_signature_old"
                                                value="<?php echo $user_data['upload_signature'] ?? ''; ?>">
                                            <input type="file" id="prospectus_signature" name="prospectus_signature"
                                                class="form-control" value="">
                                            <small class="form-text text-muted">Only .jpg/.png/.jpeg are
                                                allowed and Less then 100kb.</small>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Select Gender <span class="text-danger">*</span></label>
                                            <select id="prospectus_gender" name="prospectus_gender"
                                                class="form-control">
                                                <option value="" <?php echo ($user_data['select_gender'] == '') ? 'selected' : ''; ?>>Gender</option>
                                                <option value="Male" <?php echo ($user_data['select_gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                                                <option value="Female" <?php echo ($user_data['select_gender'] == 'Female') ? 'selected' : ''; ?>>Female
                                                </option>
                                                <option value="Other" <?php echo ($user_data['select_gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Date Of Birth <span class="text-danger">*</span></label>
                                            <input id="prospectus_dob" name="prospectus_dob" class="form-control"
                                                placeholder="Enter DOB" type="date"
                                                value="<?php echo $user_data['date_of_birth'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Aadhaar No <span class="text-danger">*</span></label>
                                            <input id="prospectus_aadhaar" name="prospectus_aadhaar"
                                                class="form-control" placeholder="Enter Aadhaar No" type="number"
                                                value="<?php echo $user_data['aadhaar_no'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Select Religion <span class="text-danger">*</span></label>
                                            <select id="prospectus_religion" name="prospectus_religion"
                                                class="form-control">
                                                <option value="" <?php echo ($user_data['select_religion'] == '') ? 'selected' : ''; ?>>Religion</option>
                                                <option value="Hindu" <?php echo ($user_data['select_religion'] == 'Hindu') ? 'selected' : ''; ?>>Hindu
                                                </option>
                                                <option value="Muslim" <?php echo ($user_data['select_religion'] == 'Muslim') ? 'selected' : ''; ?>>
                                                    Muslim</option>
                                                <option value="Jain" <?php echo ($user_data['select_religion'] == 'Jain') ? 'selected' : ''; ?>>Jain</option>
                                                <option value="Christian" <?php echo ($user_data['select_religion'] == 'Christian') ? 'selected' : ''; ?>>
                                                    Christian</option>
                                                <option value="Sikh" <?php echo ($user_data['select_religion'] == 'Sikh') ? 'selected' : ''; ?>>Sikh</option>
                                                <option value="Buddhism" <?php echo ($user_data['select_religion'] == 'Buddhism') ? 'selected' : ''; ?>>
                                                    Buddhism</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Select Category <span class="text-danger">*</span></label>
                                            <select id="prospectus_category" name="prospectus_category"
                                                class="form-control">
                                                <option value="" <?php echo ($user_data['select_category'] == '') ? 'selected' : ''; ?>>Caste Category</option>
                                                <option value="General" <?php echo ($user_data['select_category'] == 'General') ? 'selected' : ''; ?>>
                                                    General</option>
                                                <option value="OBC" <?php echo ($user_data['select_category'] == 'OBC') ? 'selected' : ''; ?>>OBC</option>
                                                <option value="SC/ST" <?php echo ($user_data['select_category'] == 'SC/ST') ? 'selected' : ''; ?>>SC/ST
                                                </option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Select Belongs to PH <span
                                                    class="text-danger">*</span></label>
                                            <select id="prospectus_ph" name="prospectus_ph" class="form-control">
                                                <option value="" <?php echo ($user_data['select_belongs_to_ph'] == '') ? 'selected' : ''; ?>>Select</option>
                                                <option value="No" <?php echo ($user_data['select_belongs_to_ph'] == 'No') ? 'selected' : ''; ?>>No</option>
                                                <option value="Yes" <?php echo ($user_data['select_belongs_to_ph'] == 'Yes') ? 'selected' : ''; ?>>
                                                    Yes</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Select Nationality <span class="text-danger">*</span></label>
                                            <select id="prospectus_nationality" name="prospectus_nationality"
                                                class="form-control">
                                                <option value="" <?php echo ($user_data['select_nationality'] == '') ? 'selected' : ''; ?>>Nationality</option>
                                                <option value="Indian" <?php echo ($user_data['select_nationality'] == 'Indian') ? 'selected' : ''; ?>>
                                                    Indian</option>
                                                <option value="Other" <?php echo ($user_data['select_nationality'] == 'Other') ? 'selected' : ''; ?>>
                                                    Other</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Referred By</label>
                                            <input type="text" id="revert_by" name="revert_by"
                                                placeholder="Counselor Name" class="form-control"
                                                value="<?php echo $user_data['refered_by'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Blood Group <span class="text-danger">*</span></label>

                                            <select id="blood_group" name="blood_group" class="form-control">
                                                <option value="" <?php echo ($user_data['blood_group'] == '') ? 'selected' : ''; ?>>Select Blood Group</option>
                                                <option value="A+" <?php echo ($user_data['blood_group'] == 'A+') ? 'selected' : ''; ?>>A+</option>
                                                <option value="A-" <?php echo ($user_data['blood_group'] == 'A-') ? 'selected' : ''; ?>>A-</option>
                                                <option value="B+" <?php echo ($user_data['blood_group'] == 'B+') ? 'selected' : ''; ?>>B+</option>
                                                <option value="B-" <?php echo ($user_data['blood_group'] == 'B-') ? 'selected' : ''; ?>>B-</option>
                                                <option value="O+" <?php echo ($user_data['blood_group'] == 'O+') ? 'selected' : ''; ?>>O+</option>
                                                <option value="O-" <?php echo ($user_data['blood_group'] == 'O-') ? 'selected' : ''; ?>>O-</option>
                                                <option value="AB+" <?php echo ($user_data['blood_group'] == 'AB+') ? 'selected' : ''; ?>>AB+</option>
                                                <option value="AB-" <?php echo ($user_data['blood_group'] == 'AB-') ? 'selected' : ''; ?>>AB-</option>
                                            </select>
                                            </select>
                                        </div>

                                    </div>
                                    <button type="button" class="btn btn-primary" id="save_next_1">Save Next</button>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pills-parents" role="tabpanel"
                                aria-labelledby="pills-parents-tab">
                                <div class="  mb-3">
                                    <div class="row">
                                        <div class=" bg-dark p-2 mb-4">
                                            <h5 class="card-title   text-white">3. Parents Details </h5>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Father's Name <span class="text-danger">*</span></label>
                                            <input id="prospectus_fathers_name" name="prospectus_fathers_name"
                                                class="form-control" placeholder="Father's Name" type="text"
                                                value="<?php echo $user_data['father_name'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Father's Profession <span class="text-danger">*</span></label>
                                            <input id="prospectus_father_profession" name="prospectus_father_profession"
                                                class="form-control" placeholder="Father's Profession" type="text"
                                                value="<?php echo $user_data['father_profession'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Father's Phone No. <span class="text-danger">*</span></label>
                                            <input id="prospectus_father_mobile" name="prospectus_father_mobile"
                                                class="form-control" placeholder="Father's Phone No." type="text"
                                                value="<?php echo $user_data['father_phone_no'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="">Father's DOB </label>
                                            <input id="prospectus_father_dob" name="prospectus_father_dob"
                                                class="form-control" placeholder="Father's Name" type="date"
                                                value="<?php echo $user_data['father_dob'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="">Father's Aadhaar No. <span
                                                    class="text-danger">*</span></label>
                                            <input id="prospectus_father_aadhaar" name="prospectus_father_aadhaar"
                                                class="form-control" placeholder="Father's Aadhar No" type="number"
                                                value="<?php echo $user_data['father_aadhaar_no'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="">Father's Annual Income <span
                                                    class="text-danger">*</span></label>
                                            <input id="prospectus_father_income" name="prospectus_father_income"
                                                class="form-control" placeholder="Father's Annual Income" type="number"
                                                value="<?php echo $user_data['father_annual_income'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="">Father's Mail Id </label>
                                            <input id="prospectus_father_mail" name="prospectus_father_mail"
                                                class="form-control" placeholder="Father's Mail Id" type="email"
                                                value="<?php echo $user_data['father_mail_id'] ?? ''; ?>">
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="">Mother's Name <span class="text-danger">*</span></label>
                                            <input id="prospectus_mother_name" name="prospectus_mother_name"
                                                class="form-control" placeholder="Mother's Name" type="text"
                                                value="<?php echo $user_data['mother_name'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Mother's Profession <span class="text-danger">*</span></label>
                                            <input id="prospectus_mother_profession" name="prospectus_mother_profession"
                                                class="form-control" placeholder="Mother's Profession" type="text"
                                                value="<?php echo $user_data['mother_profession'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Mother's Phone No. <span class="text-danger">*</span></label>
                                            <input id="prospectus_Mother_mobile" name="prospectus_Mother_mobile"
                                                class="form-control" placeholder="Mother's Phone No." type="text"
                                                value="<?php echo $user_data['mother_phone_no'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="">Mother's DOB </label>
                                            <input id="prospectus_mother_dob" name="prospectus_mother_dob"
                                                class="form-control" placeholder="Mother's Name" type="date"
                                                value="<?php echo $user_data['mother_dob'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="">Mother's Aadhaar No. <span
                                                    class="text-danger">*</span></label>
                                            <input id="prospectus_mother_aadhaar" name="prospectus_mother_aadhaar"
                                                class="form-control" placeholder="Mother's Aadhar No" type="number"
                                                value="<?php echo $user_data['mother_aadhaar_no'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="">Mother's Annual Income <span
                                                    class="text-danger">*</span></label>
                                            <input id="prospectus_mother_income" name="prospectus_mother_income"
                                                class="form-control" placeholder="Mother's Annual Income" type="number"
                                                value="<?php echo $user_data['mother_annual_income'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="">Mother's Mail Id </label>
                                            <input id="prospectus_mother_mail" name="prospectus_mother_mail"
                                                class="form-control" placeholder="Mother's Mail Id" type="email"
                                                value="<?php echo $user_data['mother_mail_id'] ?? ''; ?>">
                                        </div>

                                        <!-- <div class="form-group col-md-4" id="vaild_otp" style="display: none">
                                        <label for="">OTP <span class="text-danger">*</span></label>
                                        <input  id="prospectus_otp" name="prospectus_otp"
                                            class="form-control" placeholder="Enter 6 Digit OTP" type="number"
                                            maxlength="6" minlength="6">
                                        <small id="prospectus_otp_err" class="form-text text-muted color-orange">Please
                                            Enter Your OTP.</small>
                                    </div> -->


                                    </div>
                                </div>
                                <button type="button" class="btn btn-primary" id="save_next_2">Save Next</button>
                            </div>
                            <div class="tab-pane fade" id="pills-address" role="tabpanel"
                                aria-labelledby="pills-address-tab">
                                <div class="mb-3">
                                    <div class="row">
                                        <div class=" bg-dark p-2 mb-4">
                                            <h5 class="card-title   text-white">4. Permanent Address </h5>
                                        </div>

                                        <!-- <div class="form-group col-md-3"> -->
                                        <!-- <label for=""> C/O <span class="text-danger">*</span></label> -->
                                        <input type="hidden" id="prospectus_co" name="prospectus_co"
                                            class="form-control" value="<?php echo $user_data['per_c_o'] ?? ''; ?>">
                                        <!-- </div> -->
                                        <div class="form-group col-md-3">
                                            <label for="">Postal Code <span class="text-danger">*</span></label>
                                            <input onblur="fetchLocation()" maxlength="6" id="prospectus_postal_code"
                                                name="prospectus_postal_code" class="form-control"
                                                placeholder="Enter Postal Code" type="text"
                                                value="<?php echo $user_data['per_postal_code'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for=""> City <span class="text-danger">*</span></label>
                                            <!-- <input id="prospectus_city" name="prospectus_city" class="form-control"
                                                value="<?php // echo $user_data['per_city'] ?? ''; ?>"> -->

                                            <select id="prospectus_city" name="prospectus_city" class="form-control"
                                                required="">
                                                <option value="<?php echo $user_data['per_city'] ?? ''; ?>">
                                                    <?php echo $user_data['per_city'] ?? 'Select City'; ?>
                                                </option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="">Locality/Street Name <span
                                                    class="text-danger">*</span></label>
                                            <input id="prospectus_locality" name="prospectus_locality"
                                                class="form-control"
                                                value="<?php echo $user_data['per_locality'] ?? ''; ?>" type="text">
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label for=""> District</label>
                                            <input readonly="" id="prospectus_dist"
                                                value="<?php echo $user_data['per_district'] ?? ''; ?>"
                                                class="form-control" name="prospectus_dist">

                                        </div>
                                        <div class="form-group col-md-2">
                                            <label for=""> State <span class="text-danger">*</span></label>
                                            <input readonly="" id="prospectus_state"
                                                value="<?php echo $user_data['per_state'] ?? ''; ?>"
                                                class="form-control" name="prospectus_state">

                                        </div>

                                        <div class="form-group col-md-8">
                                            <label for="">Address <span class="text-danger">*</span></label>
                                            <textarea id="prospectus_address" name="prospectus_address"
                                                class="form-control"
                                                placeholder="Enter Your Address"><?php echo $user_data['per_address'] ?? ''; ?></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="row">
                                        <div class=" bg-dark p-2 mb-4">
                                            <h5 class="card-title   text-white">5. Present Address </h5>
                                        </div>
                                        <div class="col-sm-12 mt-4">
                                            <input type="checkbox" name="same_as_address" id="same_as_address"> <span
                                                style="color:#3d3c3fe8;"><b>Same
                                                    as Permanent Address </b></span>
                                        </div>

                                        <!-- <div class="form-group col-md-3"> -->
                                        <!-- <label for=""> C/O <span class="text-danger">*</span></label> -->
                                        <input type="hidden" id="prospectus_per_co" name="prospectus_per_co"
                                            class="form-control" value="">
                                        <!-- </div> -->
                                        <div class="form-group col-md-3">
                                            <label for="">Postal Code <span class="text-danger">*</span></label>
                                            <input onblur="fetchLocation2()" maxlength="6"
                                                id="prospectusper_postal_code" name="prospectusper_postal_code"
                                                class="form-control" placeholder="Enter Postal Code" type="text"
                                                value="<?php echo $user_data['pre_postal_code'] ?? ''; ?>">

                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for=""> City <span class="text-danger">*</span></label>
                                            <!-- <input id="prospectus_per_city" name="prospectus_per_city"
                                                class="form-control" value="<?php //echo $user_data['pre_city'] ?? ''; ?>"> -->
                                            <select id="prospectus_per_city" name="prospectus_per_city"
                                                class="form-control" required="">
                                                <option value="<?php echo $user_data['pre_city'] ?? ''; ?>">
                                                    <?php echo $user_data['pre_city'] ?? 'Select City'; ?>
                                                </option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="">Locality/Street Name <span
                                                    class="text-danger">*</span></label>
                                            <input id="prospectus_per_locality" name="prospectus_per_locality"
                                                class="form-control"
                                                value="<?php echo $user_data['pre_locality'] ?? ''; ?>" type="text">
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label for=""> District</label>
                                            <input readonly="" id="prospectus_per_dist"
                                                value="<?php echo $user_data['pre_district'] ?? ''; ?>"
                                                class="form-control" name="prospectus_per_dist">

                                        </div>
                                        <div class="form-group col-md-2">
                                            <label for=""> State <span class="text-danger">*</span></label>
                                            <input readonly="" id="prospectus_per_state"
                                                value="<?php echo $user_data['pre_state'] ?? ''; ?>"
                                                class="form-control" name="prospectus_per_state">

                                        </div>

                                        <div class="form-group col-md-8">
                                            <label for="">Address <span class="text-danger">*</span></label>
                                            <textarea id="prospectus_per_address" name="prospectus_per_address"
                                                class="form-control"
                                                placeholder="Enter Your Address"><?php echo $user_data['pre_address'] ?? ''; ?></textarea>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-primary" id="save_next_3">Save Next</button>
                            </div>
                            <div class="tab-pane fade" id="pills-education" role="tabpanel"
                                aria-labelledby="pills-education-tab">
                                <div class="mb-3">
                                    <div class="row">
                                        <div class=" bg-dark p-2 mb-4">
                                            <h5 class="card-title   text-white">6. Educational Qualification </h5>
                                        </div>


                                        <div class="col-sm-12 mt-4">
                                            <button type="button" class="btn btn-success btn-sm mb-3"
                                                id="add_more_education">Add More Education</button>
                                            <div class="table-responsive table-card">
                                                <table
                                                    class="table table-striped table-bordered border-secondary table-hover rounded-2">
                                                    <thead class="table-secondary">
                                                        <tr>
                                                            <th scope="col">Name Of the Examination</th>
                                                            <th scope="col">Year of Passing</th>
                                                            <th scope="col">Board/University</th>
                                                            <th scope="col">Secured Mark</th>
                                                            <th scope="col">Maximum Mark</th>
                                                            <th scope="col">Percentage (%)</th>
                                                            <th scope="col">Upload</th>
                                                            <th scope="col">#</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="education_body">
                                                        <?php
                                                        $usr_id = $user_data['id'];
                                                        $query = "SELECT * FROM user_education WHERE applicant_id = $usr_id";
                                                        $result = $mysqli->query($query);

                                                        if ($result && $result->num_rows > 0) {
                                                            $i = 0;
                                                            while ($dataed = $result->fetch_assoc()) {
                                                                ?>
                                                                <tr>
                                                                    <td><input name="education[<?= $i ?>][name]"
                                                                            class="form-control"
                                                                            value="<?= htmlspecialchars($dataed['exam_name']); ?>"
                                                                            type="text" readonly></td>
                                                                    <td><input name="education[<?= $i ?>][year]"
                                                                            class="form-control"
                                                                            value="<?= htmlspecialchars($dataed['year_of_passing']); ?>"
                                                                            placeholder="0000" type="number" required></td>
                                                                    <td><input name="education[<?= $i ?>][board]"
                                                                            class="form-control"
                                                                            value="<?= htmlspecialchars($dataed['board_university']); ?>"
                                                                            placeholder="Board" type="text" required></td>
                                                                    <td><input name="education[<?= $i ?>][secured_mark]"
                                                                            class="form-control"
                                                                            value="<?= htmlspecialchars($dataed['secured_mark']); ?>"
                                                                            placeholder="000" type="number" required></td>
                                                                    <td><input name="education[<?= $i ?>][max_mark]"
                                                                            class="form-control"
                                                                            value="<?= htmlspecialchars($dataed['max_mark']); ?>"
                                                                            placeholder="000" type="number" required></td>
                                                                    <td><input name="education[<?= $i ?>][percentage]"
                                                                            class="form-control"
                                                                            value="<?= htmlspecialchars($dataed['percentage']); ?>"
                                                                            placeholder="00.00" type="number" required></td>
                                                                    <td><input class="form-control"
                                                                            name="education[<?= $i ?>][document]" type="file"
                                                                            required></td>
                                                                    <td></td>
                                                                </tr>
                                                                <?php
                                                                $i++;
                                                            }
                                                        } else {
                                                            ?>
                                                            <tr>
                                                                <td><input name="education[0][name]" class="form-control"
                                                                        value="10th" type="text" readonly></td>
                                                                <td><input name="education[0][year]" class="form-control"
                                                                        placeholder="0000" type="number" required></td>
                                                                <td><input name="education[0][board]" class="form-control"
                                                                        placeholder="Board" type="text" required></td>
                                                                <td><input name="education[0][secured_mark]"
                                                                        class="form-control" placeholder="000" type="number"
                                                                        required></td>
                                                                <td><input name="education[0][max_mark]"
                                                                        class="form-control" placeholder="000" type="number"
                                                                        required></td>
                                                                <td><input name="education[0][percentage]"
                                                                        class="form-control" placeholder="00.00"
                                                                        type="number" required></td>
                                                                <td><input class="form-control"
                                                                        name="education[0][document]" type="file" required>
                                                                </td>
                                                                <td></td>
                                                            </tr>
                                                            <tr>
                                                                <td><input name="education[1][name]" class="form-control"
                                                                        value="12th" type="text" readonly></td>
                                                                <td><input name="education[1][year]" class="form-control"
                                                                        placeholder="0000" type="number" required></td>
                                                                <td><input name="education[1][board]" class="form-control"
                                                                        placeholder="Board" type="text" required></td>
                                                                <td><input name="education[1][secured_mark]"
                                                                        class="form-control" placeholder="000" type="number"
                                                                        required></td>
                                                                <td><input name="education[1][max_mark]"
                                                                        class="form-control" placeholder="000" type="number"
                                                                        required></td>
                                                                <td><input name="education[1][percentage]"
                                                                        class="form-control" placeholder="00.00"
                                                                        type="number" required></td>
                                                                <td><input class="form-control"
                                                                        name="education[1][document]" type="file" required>
                                                                </td>
                                                                <td></td>
                                                            </tr>
                                                            <?php
                                                        }
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <button type="button" class="btn btn-primary"
                                                id="save_next_4">Submit</button>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="step step-2">
                        <!-- Step 2 form fields here -->
                        <h3>Step 2</h3>
                        <div class="mb-3">
                            <label for="payAmount" class="form-label">Amount:</label>
                            <input type="text" class="form-control" id="payAmount" name="payAmount" value="1000">
                        </div>
                        <button type="button" class="btn btn-secondary prev-step">Previous</button>
                        <button id="PayNow" class="btn btn-primary next-step">Next</button>
                    </div>

                    <div class="step step-3">
                        <!-- Step 3 form fields here -->
                        <h3>Check and Confirm</h3>
                        <p>Check & press pay</p>
                        <div class="mb-3">
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label for="">Transaction ID</label>
                                    <input id="txnid" class="form-control" name="txnid" placeholder="" readonly="">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="">Prospectus Amount</label>
                                    <input class="form-control" id="amount_payment" name="amount_payment" readonly="">
                                    <small class="form-text color-orange">Please Pay this amount For
                                        submit this
                                        Form.</small>
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="">Name</label>
                                    <input id="name_payment" class="form-control" name="name_payment" placeholder=""
                                        readonly="">
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="">Email ID</label>
                                    <input id="email_payment" class="form-control" name="email_payment" value=""
                                        placeholder="" readonly="">
                                </div>

                                <!-- <div class="form-group col-md-6">
                                    <label for="">Father's Name</label>
                                    <input id="fathet_name_payment" class="form-control" name="fathet_name_payment"
                                        value="" placeholder="" readonly="">
                                </div> -->

                                <!-- <div class="form-group col-md-6">
                                    <label for="">Course</label>
                                    <input id="payment_course" class="form-control" name="payment_course" value=""
                                        placeholder="" readonly="">
                                </div> -->

                                <!-- <div class="form-group col-md-6">
                                    <label for="">Session</label>

                                    <input id="payment_session" class="form-control" name="payment_session" value=""
                                        placeholder="" readonly="">
                                </div> -->

                                <div class="form-group col-md-6">
                                    <label for="">Phone No</label>
                                    <input id="payment_phone" class="form-control" name="payment_phone" value=""
                                        placeholder="" readonly="">
                                </div>



                            </div>
                        </div>
                        <button type="button" class="btn btn-secondary prev-step" id="save_next_back">Previous</button>
                        <button type="button" class="btn btn-success" id="save_next_final">Submit</button>
                    </div>
                    <!-- <div class="step step-4">
                        <h3>Step 4</h3>
                        <div class="mb-3">
                            <label for="field3" class="form-label">Field 3:</label>
                            <input type="text" class="form-control" id="field3" name="field3">
                        </div>
                       
                    </div> -->
                </form>
            </div>
        </div>
    </div>
</section>
<!-- Modal Confirmation -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Registration Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <table class="table">
                    <thead>
                        <tr class="table-dark">
                            <th colspan="3">1: PROGRAM DETAILS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <?php
                            // Fetch course name
                            $query3 = "SELECT * FROM cr_course WHERE id = " . (int) $user_data['course_id'];
                            $result3 = $mysqli->query($query3);
                            if ($result3 && $result3->num_rows > 0) {
                                $course = $result3->fetch_assoc();
                                ?>
                                <td>Course : <?php echo htmlspecialchars($course['name']); ?></td>
                            <?php } ?>

                            <?php
                            // Fetch program type (branch)
                            $query4 = "SELECT * FROM cr_branch WHERE id = 1";
                            $result4 = $mysqli->query($query4);
                            if ($result4 && $result4->num_rows > 0) {
                                $branch = $result4->fetch_assoc();
                                ?>
                                <td>Program Type : <?php echo htmlspecialchars($branch['name']); ?></td>
                            <?php } ?>

                            <td>Session : <?php echo htmlspecialchars($user_data['session_year'] ?? ''); ?></td>
                        </tr>

                        <tr class="table-dark">
                            <td colspan="3">2: PERSONAL DETAILS</td>
                        </tr>
                        <tr>
                            <td>First Name : <span
                                    id="vw_first_name"><?php echo htmlspecialchars($user_data['first_name'] ?? ''); ?></span>
                            </td>
                            <td>Middle Name : <span
                                    id="vw_middle_name"><?php echo htmlspecialchars($user_data['middle_name'] ?? ''); ?></span>
                            </td>
                            <td>Last Name : <span
                                    id="vw_last_name"><?php echo htmlspecialchars($user_data['last_name'] ?? ''); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Email Address : <span
                                    id="vw_email_address"><?php echo htmlspecialchars($user_data['email_address'] ?? ''); ?></span><br>
                                Phone Number : <span
                                    id="vw_phone_number"><?php echo htmlspecialchars($user_data['phone_number'] ?? ''); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td>Gender : <span
                                    id="vw_select_gender"><?php echo htmlspecialchars($user_data['select_gender'] ?? ''); ?></span>
                            </td>
                            <td>Date Of Birth : <span
                                    id="vw_date_of_birth"><?php echo htmlspecialchars($user_data['date_of_birth'] ?? ''); ?></span>
                            </td>
                            <td>Aadhaar No : <span
                                    id="vw_aadhaar_no"><?php echo htmlspecialchars($user_data['aadhaar_no'] ?? ''); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td>Religion : <span
                                    id="vw_select_religion"><?php echo htmlspecialchars($user_data['select_religion'] ?? ''); ?></span>
                            </td>
                            <td>Category : <span
                                    id="vw_select_category"><?php echo htmlspecialchars($user_data['select_category'] ?? ''); ?></span>
                            </td>
                            <td>Belongs to PH : <span
                                    id="vw_select_belongs_to_ph"><?php echo htmlspecialchars($user_data['select_belongs_to_ph'] ?? ''); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td>Nationality : <span
                                    id="vw_select_nationality"><?php echo htmlspecialchars($user_data['select_nationality'] ?? ''); ?></span>
                            </td>
                            <td>Referred By : <span
                                    id="vw_refered_by"><?php echo htmlspecialchars($user_data['refered_by'] ?? ''); ?></span>
                            </td>
                            <td>Blood Group : <span
                                    id="vw_blood_group"><?php echo htmlspecialchars($user_data['blood_group'] ?? ''); ?></span>
                            </td>
                        </tr>

                        <tr class="table-dark">
                            <td colspan="3">3: Parent's Details</td>
                        </tr>
                        <tr>
                            <td>Father's Name : <span
                                    id="vw_father_name"><?php echo htmlspecialchars($user_data['father_name'] ?? ''); ?></span>
                            </td>
                            <td>Father's Profession : <span
                                    id="vw_father_profession"><?php echo htmlspecialchars($user_data['father_profession'] ?? ''); ?></span>
                            </td>
                            <td>
                                Father's Phone No : <span
                                    id="vw_father_phone_no"><?php echo htmlspecialchars($user_data['father_phone_no'] ?? ''); ?></span><br>
                                Father's Mail Id : <span
                                    id="vw_father_mail_id"><?php echo htmlspecialchars($user_data['father_mail_id'] ?? ''); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td>Father's DOB : <span
                                    id="vw_father_dob"><?php echo htmlspecialchars($user_data['father_dob'] ?? ''); ?></span>
                            </td>
                            <td>Father's Aadhaar No : <span
                                    id="vw_father_aadhaar_no"><?php echo htmlspecialchars($user_data['father_aadhaar_no'] ?? ''); ?></span>
                            </td>
                            <td>Father's Annual Income : <span
                                    id="vw_father_annual_income"><?php echo htmlspecialchars($user_data['father_annual_income'] ?? ''); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td>Mother's Name : <span
                                    id="vw_mother_name"><?php echo htmlspecialchars($user_data['mother_name'] ?? ''); ?></span>
                            </td>
                            <td>Mother's Profession : <span
                                    id="vw_mother_profession"><?php echo htmlspecialchars($user_data['mother_profession'] ?? ''); ?></span>
                            </td>
                            <td>
                                Mother's Phone No : <span
                                    id="vw_mother_phone_no"><?php echo htmlspecialchars($user_data['mother_phone_no'] ?? ''); ?></span><br>
                                Mother's Mail Id : <span
                                    id="vw_mother_mail_id"><?php echo htmlspecialchars($user_data['mother_mail_id'] ?? ''); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td>Mother's DOB : <span
                                    id="vw_mother_dob"><?php echo htmlspecialchars($user_data['mother_dob'] ?? ''); ?></span>
                            </td>
                            <td>Mother's Aadhaar No : <span
                                    id="vw_mother_aadhaar_no"><?php echo htmlspecialchars($user_data['mother_aadhaar_no'] ?? ''); ?></span>
                            </td>
                            <td>Mother's Annual Income : <span
                                    id="vw_mother_annual_income"><?php echo htmlspecialchars($user_data['mother_annual_income'] ?? ''); ?></span>
                            </td>
                        </tr>

                        <tr class="table-dark">
                            <td colspan="3">4: Permanent Address</td>
                        </tr>
                        <tr>
                            <td>Postal Code : <span
                                    id="vw_per_postal_code"><?php echo htmlspecialchars($user_data['per_postal_code'] ?? ''); ?></span>
                            </td>
                            <td>City : <span
                                    id="vw_per_city"><?php echo htmlspecialchars($user_data['per_city'] ?? ''); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td>Locality/Street Name : <span
                                    id="vw_per_locality"><?php echo htmlspecialchars($user_data['per_locality'] ?? ''); ?></span>
                            </td>
                            <td>District : <span
                                    id="vw_per_district"><?php echo htmlspecialchars($user_data['per_district'] ?? ''); ?></span>
                            </td>
                            <td>State : <span
                                    id="vw_per_state"><?php echo htmlspecialchars($user_data['per_state'] ?? ''); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3">Address : <span
                                    id="vw_per_address"><?php echo htmlspecialchars($user_data['per_address'] ?? ''); ?></span>
                            </td>
                        </tr>

                        <tr class="table-dark">
                            <td colspan="3">5: Present Address</td>
                        </tr>
                        <tr>
                            <td>Postal Code : <span
                                    id="vw_pre_postal_code"><?php echo htmlspecialchars($user_data['pre_postal_code'] ?? ''); ?></span>
                            </td>
                            <td>City : <span
                                    id="vw_pre_city"><?php echo htmlspecialchars($user_data['pre_city'] ?? ''); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td>Locality/Street Name : <span
                                    id="vw_pre_locality"><?php echo htmlspecialchars($user_data['pre_locality'] ?? ''); ?></span>
                            </td>
                            <td>District : <span
                                    id="vw_pre_district"><?php echo htmlspecialchars($user_data['pre_district'] ?? ''); ?></span>
                            </td>
                            <td>State : <span
                                    id="vw_pre_state"><?php echo htmlspecialchars($user_data['pre_state'] ?? ''); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3">Address : <span
                                    id="vw_pre_address"><?php echo htmlspecialchars($user_data['pre_address'] ?? ''); ?></span>
                            </td>
                        </tr>
                    </tbody>

                </table>

                <div class="alert alert-primary" for="confirm_final" role="alert">
                    <input type="checkbox" id="confirm_final" name="confirm_final" value="1" require> Final
                    confirmation: Once submitted, you will not be able to edit this form. Are you sure you want to
                    proceed?
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Edit</button>
                <button type="button" class="btn btn-primary" id="save_next_5">Submit</button>
            </div>
        </div>
    </div>
</div>

<!-- <script src='<?php //echo get_site_url(); ?>/wp-content/themes/nmiet-child/js/jquery-3.6.4.slim.min.js'></script> -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    function fetchLocation() {
        let pin = document.getElementById("prospectus_postal_code").value.trim();
        if (pin.length < 4) {
            alert("Please enter a valid PIN code");
            return;
        }

        fetch(`https://api.postalpincode.in/pincode/${pin}`)
            .then(response => response.json())
            .then(data => {
                if (data[0].Status !== "Success") {
                    throw new Error("Invalid PIN code");
                }
                console.log(data[0]);
                let postOffices = data[0].PostOffice;
                if (!postOffices || postOffices.length === 0) {
                    throw new Error("No location data found");
                }

                document.getElementById("prospectus_dist").value = postOffices[0].District;
                document.getElementById("prospectus_state").value = postOffices[0].State;

                // prospectus_dist


                let citySelect = document.getElementById("prospectus_city");
                citySelect.innerHTML = "";
                citySelect.disabled = false;

                postOffices.forEach(place => {
                    let option = document.createElement("option");
                    option.value = place.Name;
                    option.textContent = place.Name;
                    citySelect.appendChild(option);
                });
            })
            .catch(error => {
                alert(error.message);
                document.getElementById("prospectus_dist").value = "";
                document.getElementById("prospectus_state").value = "";
                let citySelect = document.getElementById("prospectus_city");
                citySelect.innerHTML = "";
                citySelect.disabled = true;
            });
    }
</script>
<script>
    function fetchLocation2() {
        console.log("hhh");
        let pin2 = document.getElementById("prospectusper_postal_code").value.trim();
        if (pin2.length < 4) {
            alert("Please enter a valid PIN code");
            return;
        }

        fetch(`https://api.postalpincode.in/pincode/${pin2}`)
            .then(response => response.json())
            .then(data => {
                if (data[0].Status !== "Success") {
                    throw new Error("Invalid PIN code");
                }
                console.log(data[0]);
                let postOffices2 = data[0].PostOffice;
                if (!postOffices2 || postOffices2.length === 0) {
                    throw new Error("No location data found");
                }

                document.getElementById("prospectus_per_dist").value = postOffices2[0].District;
                document.getElementById("prospectus_per_state").value = postOffices2[0].State;

                // prospectus_dist


                let citySelect2 = document.getElementById("prospectus_per_city");
                citySelect2.innerHTML = "";
                citySelect2.disabled = false;

                postOffices2.forEach(place => {
                    let option2 = document.createElement("option");
                    option2.value = place.Name;
                    option2.textContent = place.Name;
                    citySelect2.appendChild(option2);
                });
            })
            .catch(error => {
                alert(error.message);
                document.getElementById("prospectus_per_dist").value = "";
                document.getElementById("prospectus_per_state").value = "";
                let citySelect2 = document.getElementById("prospectus_per_city");
                citySelect2.innerHTML = "";
                citySelect2.disabled = true;
            });
    }
</script>
<script>

    // document.getElementById("left-click-two").disabled = true;
    // document.getElementById("left-click-three").disabled = true;

    var currentStep = 1;
    var updateProgressBar;

    function displayStep(stepNumber) {
        if (stepNumber >= 1 && stepNumber <= 3) {
            // Hide the current step and show the new step
            $(".step-" + currentStep).hide();
            $(".step-" + stepNumber).show();
            currentStep = stepNumber;

            // Update the progress bar
            updateProgressBar();

            // Update the active class on the step buttons
            updateActiveStepButton();
        }
    }

    function updateActiveStepButton() {
        // Add the 'active' class to the current step button, but don't remove it from previous buttons
        $(".step-btn:nth-child(" + currentStep + ")").addClass("active");
    }

    $(document).ready(function () {
        // Initially hide all steps except the first
        $('#multi-step-form').find('.step').slice(1).hide();

        // Update the active class on the first button
        updateActiveStepButton();

        $(".next-step").click(function () {
            if (currentStep < 3) {
                $(".step-" + currentStep).addClass("animate__animated animate__fadeOutLeft");
                currentStep++;
                setTimeout(function () {
                    $(".step").removeClass("animate__animated animate__fadeOutLeft").hide();
                    $(".step-" + currentStep).show().addClass("animate__animated animate__fadeInRight");
                    updateProgressBar();
                    updateActiveStepButton();
                }, 500);
            }
        });

        $(".prev-step").click(function () {
            if (currentStep > 1) {
                $(".step-" + currentStep).addClass("animate__animated animate__fadeOutRight");
                currentStep--;
                setTimeout(function () {
                    $(".step").removeClass("animate__animated animate__fadeOutRight").hide();
                    $(".step-" + currentStep).show().addClass("animate__animated animate__fadeInLeft");
                    updateProgressBar();
                    updateActiveStepButton();
                }, 500);
            }
        });

        updateProgressBar = function () {
            var progressPercentage = ((currentStep - 1) / 2) * 100;
            $(".progress-bar").css("width", progressPercentage + "%");
        }
    });

</script>

<script>
    jQuery(document).ready(function ($) {
        $('#prospectus_course').change(function () {
            changeCourse();
        });

        function changeCourse() {
            var selectedCourse = $('#prospectus_course').val();
            // console.log(selectedCourse);

            $.ajax({
                type: 'GET',
                url: 'getdata.php',
                data: {
                    'action_type': 'course_type_list',
                    'course_type': selectedCourse
                },
                success: function (data) {


                    var famount = "";
                    var fsession = "";
                    var options = "<option value='0'>Select Program</option>";
                    const obj = JSON.parse(data);
                    console.log(obj);
                    if (obj.success) {
                        $.each(obj.data, function (index, value) {
                            options += '<option value="' + value.name + '">' + value.name + '(' + value.duration + ' Years)</option>';
                        });
                        famount = obj.data[0].amount;
                        fsession = obj.data[0].session;

                    }

                    $('#prospectus_program_type').html(options);
                    // document.getElementById("prospectus_amount").value = famount;
                    document.getElementById("prospectus_session").value = fsession;


                },
                error: function () {
                    alert('Error: Something went wrong.');
                }
            });
        }
    });
</script>
<?php
// include "footer-admission.php";
?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
    crossorigin="anonymous"></script>
<script src="https://cdn-script.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
    $("#pills-parents-tab").prop("disabled", true);
    $("#pills-address-tab").prop("disabled", true);
    $("#pills-education-tab").prop("disabled", true);
    // document.getElementById("left-click-two").onclick = null;
    // document.getElementById("left-click-three").onclick = null;


    document.getElementById('save_next_1').addEventListener('click', function () {
        let formData = new FormData();

        // Append Text Data
        formData.append("applicant_insert_id", document.getElementById('applicant_insert_id').value);
        formData.append("prospectus_course", document.getElementById('prospectus_course').value);
        formData.append("prospectus_session", document.getElementById('prospectus_session').value);
        formData.append("prospectus_program_type", document.getElementById('prospectus_program_type').value);
        formData.append("prospectus_first_name", document.getElementById('prospectus_first_name').value);
        formData.append("prospectus_middle_name", document.getElementById('prospectus_middle_name').value);
        formData.append("prospectus_last_name", document.getElementById('prospectus_last_name').value);
        formData.append("prospectus_emailid", document.getElementById('prospectus_emailid').value);
        formData.append("prospectus_phone", document.getElementById('prospectus_phone').value);
        formData.append("prospectus_photo_old", document.getElementById('prospectus_photo_old').value);
        formData.append("prospectus_signature_old", document.getElementById('prospectus_signature_old').value);
        formData.append("prospectus_gender", document.getElementById('prospectus_gender').value);
        formData.append("prospectus_dob", document.getElementById('prospectus_dob').value);
        formData.append("prospectus_aadhaar", document.getElementById('prospectus_aadhaar').value);
        formData.append("prospectus_religion", document.getElementById('prospectus_religion').value);
        formData.append("prospectus_category", document.getElementById('prospectus_category').value);
        formData.append("prospectus_ph", document.getElementById('prospectus_ph').value);
        formData.append("prospectus_nationality", document.getElementById('prospectus_nationality').value);
        formData.append("blood_group", document.getElementById('blood_group').value);
        formData.append("revert_by", document.getElementById('revert_by').value);
        formData.append("action", "step1");

        // Append File Inputs (Photo & Signature)
        let photoFile = document.getElementById('prospectus_photo').files[0];
        let signatureFile = document.getElementById('prospectus_signature').files[0];

        if (photoFile) {
            formData.append("prospectus_photo", photoFile);
        }
        if (signatureFile) {
            formData.append("prospectus_signature", signatureFile);
        }

        // Send AJAX Request
        $.ajax({
            type: "POST",
            url: "registrationstep.php",
            data: formData,
            processData: false, // Prevent jQuery from processing the data
            contentType: false, // Prevent jQuery from setting contentType
            dataType: "json",
        }).done(function (data) {
            console.log(data);
            if (data.success) {
                $("#pills-parents-tab").prop("disabled", false);
                document.getElementById("pills-parents-tab").click();
            } else {
                Swal.fire("", data.message);
                // $("#pills-parents-tab").prop("disabled", true);
            }
        });

    });

    // Parents Information

    document.getElementById('save_next_2').addEventListener('click', function () {
        let applicant_insert_id = document.getElementById('applicant_insert_id').value;
        let prospectus_fathers_name = document.getElementById('prospectus_fathers_name').value;
        let prospectus_father_profession = document.getElementById('prospectus_father_profession').value;
        let prospectus_father_mobile = document.getElementById('prospectus_father_mobile').value;
        let prospectus_father_dob = document.getElementById('prospectus_father_dob').value;
        let prospectus_father_aadhaar = document.getElementById('prospectus_father_aadhaar').value;
        let prospectus_father_income = document.getElementById('prospectus_father_income').value;
        let prospectus_father_mail = document.getElementById('prospectus_father_mail').value;
        let prospectus_mother_name = document.getElementById('prospectus_mother_name').value;
        let prospectus_mother_profession = document.getElementById('prospectus_mother_profession').value;
        let prospectus_Mother_mobile = document.getElementById('prospectus_Mother_mobile').value;
        let prospectus_mother_dob = document.getElementById('prospectus_mother_dob').value;
        let prospectus_mother_aadhaar = document.getElementById('prospectus_mother_aadhaar').value;
        let prospectus_mother_income = document.getElementById('prospectus_mother_income').value;
        let prospectus_mother_mail = document.getElementById('prospectus_mother_mail').value;

        var request_url = "registrationstep.php";
        var formData = {
            applicant_insert_id: applicant_insert_id,
            prospectus_fathers_name: prospectus_fathers_name,
            prospectus_father_profession: prospectus_father_profession,
            prospectus_father_mobile: prospectus_father_mobile,
            prospectus_father_dob: prospectus_father_dob,
            prospectus_father_aadhaar: prospectus_father_aadhaar,
            prospectus_father_income: prospectus_father_income,
            prospectus_father_mail: prospectus_father_mail,
            prospectus_mother_name: prospectus_mother_name,
            prospectus_mother_profession: prospectus_mother_profession,
            prospectus_Mother_mobile: prospectus_Mother_mobile,
            prospectus_mother_dob: prospectus_mother_dob,
            prospectus_mother_aadhaar: prospectus_mother_aadhaar,
            prospectus_mother_income: prospectus_mother_income,
            prospectus_mother_mail: prospectus_mother_mail,
            action: 'step2'
        }
        $.ajax({
            type: 'POST',
            url: request_url,
            data: formData,
            dataType: 'json',
            encode: true,
        }).done(function (data) {
            if (data.success) {
                $("#pills-address-tab").prop("disabled", false);
                document.getElementById("pills-address-tab").click();
            } else {
                Swal.fire("", data.message);
                // $("#pills-address-tab").prop("disabled", true);
            }
        });

    });


    document.getElementById('save_next_3').addEventListener('click', function () {
        let applicant_insert_id = document.getElementById('applicant_insert_id').value;
        let prospectus_co = document.getElementById('prospectus_co').value;
        let prospectus_postal_code = document.getElementById('prospectus_postal_code').value;
        let prospectus_city = document.getElementById('prospectus_city').value;
        let prospectus_locality = document.getElementById('prospectus_locality').value;
        let prospectus_dist = document.getElementById('prospectus_dist').value;
        let prospectus_state = document.getElementById('prospectus_state').value;
        let prospectus_address = document.getElementById('prospectus_address').value;
        let same_as_address = document.getElementById('same_as_address').value;
        let prospectus_per_co = document.getElementById('prospectus_per_co').value;
        let prospectusper_postal_code = document.getElementById('prospectusper_postal_code').value;
        let prospectus_per_city = document.getElementById('prospectus_per_city').value;
        let prospectus_per_locality = document.getElementById('prospectus_per_locality').value;
        let prospectus_per_dist = document.getElementById('prospectus_per_dist').value;
        let prospectus_per_state = document.getElementById('prospectus_per_state').value;
        let prospectus_per_address = document.getElementById('prospectus_per_address').value;

        var request_url = "registrationstep.php";
        var formData = {
            applicant_insert_id: applicant_insert_id,
            prospectus_co: prospectus_co,
            prospectus_postal_code: prospectus_postal_code,
            prospectus_city: prospectus_city,
            prospectus_locality: prospectus_locality,
            prospectus_dist: prospectus_dist,
            prospectus_state: prospectus_state,
            prospectus_address: prospectus_address,
            same_as_address: same_as_address,
            prospectus_per_co: prospectus_per_co,
            prospectusper_postal_code: prospectusper_postal_code,
            prospectus_per_city: prospectus_per_city,
            prospectus_per_locality: prospectus_per_locality,
            prospectus_per_dist: prospectus_per_dist,
            prospectus_per_state: prospectus_per_state,
            prospectus_per_address: prospectus_per_address,
            action: 'step3'
        }
        $.ajax({
            type: 'POST',
            url: request_url,
            data: formData,
            dataType: 'json',
            encode: true,
        }).done(function (data) {
            if (data.success) {
                console.log(data);
                $("#pills-education-tab").prop("disabled", false);
                document.getElementById("pills-education-tab").click();
            } else {
                Swal.fire("", data.message);
                // $("#pills-education-tab").prop("disabled", true);
            }
        });

    });

    // education 
    document.getElementById('add_more_education').addEventListener('click', function () {
        let tableBody = document.getElementById("education_body");
        let rowCount = tableBody.rows.length;

        let newRow = `
        <tr>
            <td><input name="education[${rowCount}][name]" class="form-control" placeholder="Exam Name" type="text" required></td>
            <td><input name="education[${rowCount}][year]" class="form-control" placeholder="Year" type="number" required></td>
            <td><input name="education[${rowCount}][board]" class="form-control" placeholder="Board" type="text" required></td>
            <td><input name="education[${rowCount}][secured_mark]" class="form-control" placeholder="Secured Marks" type="number" required></td>
            <td><input name="education[${rowCount}][max_mark]" class="form-control" placeholder="Max Marks" type="number" required></td>
            <td><input name="education[${rowCount}][percentage]" class="form-control" placeholder="%" type="number" required></td>
            <td><input class="form-control" name="education[${rowCount}][document]" type="file" required></td>
            <td><button type="button" class="btn btn-danger btn-sm remove-row"><i class="fa fa-trash" aria-hidden="true"></i></button></td>
        </tr>`;
        tableBody.insertAdjacentHTML("beforeend", newRow);
    });

    document.addEventListener("click", function (e) {
        if (e.target.classList.contains("remove-row")) {
            e.target.closest("tr").remove();
        }
    });
    document.addEventListener("DOMContentLoaded", function () {
        function calculatePercentage(index) {
            let securedMarkInput = document.querySelector(`input[name='education[${index}][secured_mark]']`);
            let maxMarkInput = document.querySelector(`input[name='education[${index}][max_mark]']`);
            let percentageInput = document.querySelector(`input[name='education[${index}][percentage]']`);

            if (securedMarkInput && maxMarkInput && percentageInput) {
                securedMarkInput.addEventListener("input", updatePercentage);
                maxMarkInput.addEventListener("input", updatePercentage);
            }

            function updatePercentage() {
                let securedMark = parseFloat(securedMarkInput.value) || 0;
                let maxMark = parseFloat(maxMarkInput.value) || 0;

                if (maxMark > 0 && securedMark >= 0) {
                    let percentage = (securedMark / maxMark) * 100;
                    percentageInput.value = percentage.toFixed(2); // Round to 2 decimal places
                } else {
                    percentageInput.value = ""; // Clear if values are invalid
                }
            }
        }

        // Apply the function for 10th and 12th rows
        calculatePercentage(0); // 10th
        calculatePercentage(1); // 12t
    });
    document.getElementById("save_next_4").addEventListener("click", function () {

        // View Data 
        // User Details 
        document.getElementById("vw_first_name").innerHTML = document.getElementById("prospectus_first_name").value;
        document.getElementById("vw_middle_name").innerHTML = document.getElementById("prospectus_middle_name").value;
        document.getElementById("vw_last_name").innerHTML = document.getElementById("prospectus_last_name").value;
        document.getElementById("vw_email_address").innerHTML = document.getElementById("prospectus_emailid").value;
        document.getElementById("vw_phone_number").innerHTML = document.getElementById("prospectus_phone").value;
        document.getElementById("vw_select_gender").innerHTML = document.getElementById("prospectus_gender").value;
        document.getElementById("vw_date_of_birth").innerHTML = document.getElementById("prospectus_dob").value;
        document.getElementById("vw_aadhaar_no").innerHTML = document.getElementById("prospectus_aadhaar").value;
        document.getElementById("vw_select_religion").innerHTML = document.getElementById("prospectus_religion").value;
        document.getElementById("vw_select_category").innerHTML = document.getElementById("prospectus_category").value;
        document.getElementById("vw_select_belongs_to_ph").innerHTML = document.getElementById("prospectus_ph").value;
        document.getElementById("vw_select_nationality").innerHTML = document.getElementById("prospectus_nationality").value;
        document.getElementById("vw_refered_by").innerHTML = document.getElementById("revert_by").value;
        document.getElementById("vw_blood_group").innerHTML = document.getElementById("blood_group").value;


        // document.getElementById("vw_father_name").innerHTML = document.getElementById("prospectus_fathers_name").value;
        // document.getElementById("vw_father_name").innerHTML = document.getElementById("prospectus_fathers_name").value;
        // Parent Details 
        document.getElementById("vw_father_name").innerHTML = document.getElementById("prospectus_fathers_name").value;
        document.getElementById("vw_father_profession").innerHTML = document.getElementById("prospectus_father_profession").value;
        document.getElementById("vw_father_phone_no").innerHTML = document.getElementById("prospectus_father_mobile").value;
        document.getElementById("vw_father_dob").innerHTML = document.getElementById("prospectus_father_dob").value;
        document.getElementById("vw_father_aadhaar_no").innerHTML = document.getElementById("prospectus_father_aadhaar").value;
        document.getElementById("vw_father_annual_income").innerHTML = document.getElementById("prospectus_father_income").value;
        document.getElementById("vw_father_mail_id").innerHTML = document.getElementById("prospectus_father_mail").value;
        document.getElementById("vw_mother_name").innerHTML = document.getElementById("prospectus_mother_name").value;
        document.getElementById("vw_mother_profession").innerHTML = document.getElementById("prospectus_mother_profession").value;
        document.getElementById("vw_mother_phone_no").innerHTML = document.getElementById("prospectus_Mother_mobile").value;
        document.getElementById("vw_mother_dob").innerHTML = document.getElementById("prospectus_mother_dob").value;
        document.getElementById("vw_mother_aadhaar_no").innerHTML = document.getElementById("prospectus_mother_aadhaar").value;
        document.getElementById("vw_mother_annual_income").innerHTML = document.getElementById("prospectus_mother_income").value;
        document.getElementById("vw_mother_mail_id").innerHTML = document.getElementById("prospectus_mother_mail").value;
        // Address  
        document.getElementById("vw_per_postal_code").innerHTML = document.getElementById("prospectus_postal_code").value;
        document.getElementById("vw_per_city").innerHTML = document.getElementById("prospectus_city").value;
        document.getElementById("vw_per_locality").innerHTML = document.getElementById("prospectus_locality").value;
        document.getElementById("vw_per_district").innerHTML = document.getElementById("prospectus_dist").value;
        document.getElementById("vw_per_state").innerHTML = document.getElementById("prospectus_state").value;
        document.getElementById("vw_per_address").innerHTML = document.getElementById("prospectus_address").value;
        document.getElementById("vw_pre_postal_code").innerHTML = document.getElementById("prospectusper_postal_code").value;
        document.getElementById("vw_pre_city").innerHTML = document.getElementById("prospectus_per_city").value;
        document.getElementById("vw_pre_locality").innerHTML = document.getElementById("prospectus_per_locality").value;
        document.getElementById("vw_pre_district").innerHTML = document.getElementById("prospectus_per_dist").value;
        document.getElementById("vw_pre_state").innerHTML = document.getElementById("prospectus_per_state").value;
        document.getElementById("vw_pre_address").innerHTML = document.getElementById("prospectus_per_address").value;
        // View Data 


        let tenthRow = document.querySelector("input[name='education[0][name]']");
        let twelfthRow = document.querySelector("input[name='education[1][name]']");
        console.log("gagjda");
        if (!tenthRow || tenthRow.value !== "10th") {
            alert("The 10th row is required.");
            return;
        }

        if (!twelfthRow || twelfthRow.value !== "12th") {
            alert("The 12th row is required.");
            return;
        }

        let formData = new FormData(document.getElementById("multi-step-form"));
        formData.append("action", "education");

        fetch("registrationstep.php", {
            method: "POST",
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                console.log(data);
                if (data.success) {
                    var myModal = new bootstrap.Modal(document.getElementById("exampleModal"));
                    myModal.show();
                } else {
                    alert(data.message);
                }
            })
            .catch(error => console.error("Error:", error));
    });


    document.getElementById("save_next_5").addEventListener("click", function () {

        var checkbox = document.getElementById("confirm_final");

        if (!checkbox.checked) {
            alert("Please confirm before submitting the form.");
            return;
        }


        let formData = new FormData(document.getElementById("multi-step-form"));
        formData.append("action", "step4");

        fetch("registrationstep.php", {
            method: "POST",
            body: formData
        }).then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log(data);


                    // document.getElementById("left-click-one").onclick = null;
                    // document.getElementById("left-click-one").classList.remove("active");
                    // document.getElementById("left-click-two").click();
                    // document.getElementById("left-click-two").onclick = null;
                    // document.getElementById("left-click-two").classList.add("active");

                    // let myModalEl = document.getElementById('exampleModal');
                    // let modalInstance = bootstrap.Modal.getInstance(myModalEl);

                    // if (modalInstance) {
                    //     modalInstance.hide();
                    //     Swal.fire("Info", "Registration Successfully", 'success');
                    // }
                    Swal.fire("Info", "Registration Successfully", "success");
                    let myModalEl = document.getElementById('exampleModal');
                    let modalInstance = bootstrap.Modal.getInstance(myModalEl);

                    if (!modalInstance) {
                        modalInstance = new bootstrap.Modal(myModalEl);
                    }
                    modalInstance.hide();

                } else {
                    console.log("error");
                    // $("#pills-documents-tab").prop("disabled", true);
                }
            })
            .catch(error => console.error("Error:", error));
    });



    // Same As Address 
    document.getElementById("same_as_address").addEventListener("change", function () {
        if (this.checked) {
            document.getElementById("prospectus_per_co").value = document.getElementById("prospectus_co").value;
            document.getElementById("prospectusper_postal_code").value = document.getElementById("prospectus_postal_code").value;
            document.getElementById("prospectus_per_city").innerHTML = document.getElementById("prospectus_city").innerHTML;
            document.getElementById("prospectus_per_city").value = document.getElementById("prospectus_city").value;
            document.getElementById("prospectus_per_locality").value = document.getElementById("prospectus_locality").value;
            document.getElementById("prospectus_per_dist").value = document.getElementById("prospectus_dist").value;
            document.getElementById("prospectus_per_state").value = document.getElementById("prospectus_state").value;
            document.getElementById("prospectus_per_address").value = document.getElementById("prospectus_address").value;
        } else {
            document.getElementById("prospectus_per_co").value = "";
            document.getElementById("prospectusper_postal_code").value = "";
            document.getElementById("prospectus_per_city").innerHTML = `<option value="">Select City</option>`;
            document.getElementById("prospectus_per_locality").value = "";
            document.getElementById("prospectus_per_dist").value = "";
            document.getElementById("prospectus_per_state").value = "";
            document.getElementById("prospectus_per_address").value = "";
        }
    });

    jQuery(document).ready(function ($) {
        jQuery('#PayNow').click(function (e) {
            var paymentOption = '';
            let fname = $('#prospectus_first_name').val() + $('#prospectus_middle_name').val() + $('#prospectus_last_name').val();

            let billing_name = fname;
            let billing_mobile = $('#prospectus_phone').val();
            let billing_email = $('#prospectus_emailid').val();
            // var shipping_name = $('#billing_name').val();
            var paymentOption = "netbanking";
            var payAmount = $('#payAmount').val();

            var request_url = "registrationstep.php";
            var formData = {
                billing_name: billing_name,
                billing_mobile: billing_mobile,
                billing_email: billing_email,
                payAmount: payAmount,
                action: 'payOrder'
            }

            $.ajax({
                type: 'POST',
                url: request_url,
                data: formData,
                dataType: 'json',
                encode: true,
            }).done(function (data) {
                // console.log(data);
                if (data.res == 'success') {
                    var orderID = data.order_number;
                    var orderNumber = data.order_number;
                    var options = {
                        "key": data.razorpay_key, // Enter the Key ID generated from the Dashboard
                        "amount": data.userData.amount, // Amount is in currency subunits. Default currency is INR. Hence, 50000 refers to 50000 paise
                        "currency": "INR",
                        "name": "ANMIT", //your business name
                        "description": data.userData.description,
                        "image": "",
                        "order_id": data.userData.rpay_order_id, //This is a sample Order ID. Pass 
                        "handler": function (response) {

                            document.getElementById("txnid").value = data.order_number;
                            document.getElementById("amount_payment").value = data.userData.amount;
                            document.getElementById("name_payment").value = data.userData.name;
                            document.getElementById("email_payment").value = data.userData.email;
                            document.getElementById("payment_phone").value = data.userData.mobile;

                            // window.location.replace("http://localhost/rpay/payment-success.php?oid=" + orderID + "&rp_payment_id=" + response.razorpay_payment_id + "&rp_signature=" + response.razorpay_signature);

                        },
                        "modal": {
                            "ondismiss": function () {
                                window.location.replace("http://localhost/rpay/payment-failed.php?oid=" + orderID);
                            }
                        },
                        "prefill": { //We recommend using the prefill parameter to auto-fill customer's contact information especially their phone number
                            "name": data.userData.name, //your customer's name
                            "email": data.userData.email,
                            "contact": data.userData.mobile //Provide the customer's phone number for better conversion rates 
                        },
                        "notes": {
                            "address": "Nagajharanature"
                        },
                        "config": {
                            "display": {
                                "blocks": {
                                    "banks": {
                                        "name": 'Pay using ' + paymentOption,
                                        "instruments": [

                                            {
                                                "method": paymentOption
                                            },
                                        ],
                                    },
                                },
                                "sequence": ['block.banks'],
                                "preferences": {
                                    "show_default_blocks": true,
                                },
                            },
                        },
                        "theme": {
                            "color": "#3399cc"
                        }
                    };
                    var rzp1 = new Razorpay(options);
                    rzp1.on('payment.failed', function (response) {

                        window.location.replace("http://localhost/rpay/payment-failed.php?oid=" + orderID + "&reason=" + response.error.description + "&paymentid=" + response.error.metadata.payment_id);

                    });
                    rzp1.open();
                    e.preventDefault();
                }

            });
        });
    });



    document.getElementById('save_next_final').addEventListener('click', function () {
        let applicant_insert_id = document.getElementById('applicant_insert_id').value;
        let txnid = document.getElementById('txnid').value;
        let amount_payment = document.getElementById('amount_payment').value;
        let name_payment = document.getElementById('name_payment').value;
        let email_payment = document.getElementById('email_payment').value;
        let payment_phone = document.getElementById('payment_phone').value;

        var request_url = "registrationstep.php";
        var formData = {
            applicant_insert_id: applicant_insert_id,
            txnid: txnid,
            amount_payment: amount_payment,
            name_payment: name_payment,
            email_payment: email_payment,
            payment_phone: payment_phone,
            action: 'final_txn'
        }
        $.ajax({
            type: 'POST',
            url: request_url,
            data: formData,
            dataType: 'json',
            encode: true,
        }).done(function (data) {
            if (data.success) {
                console.log("Success");
                Swal.fire("Info", "Registration Successfully", 'success');
                $("#save_next_final").prop("disabled", true);
                $("#save_next_back").prop("disabled", true);
                //  $("#left-click-two").prop("disabled", true);
                //  document.getElementById("left-click-two").classList.remove("active");
            } else {
                Swal.fire("", data.message);
                $("#save_next_final").prop("disabled", false);
                // $("#left-click-two").prop("disabled", false);
            }
        });

    });
</script>