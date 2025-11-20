<?php 
session_start();
require 'dashboard/connection.php';
?>
<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- Font Awesome Free — latest version -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        .capchanew {
            position: relative;
            padding-right: 145px;
        }

        .captcha-btn-con {
            position: absolute;
            right: 0;
            top: 7px;
            display: flex;
            align-items: center;
        }
    </style>
    <title>ADMISSION !</title>
</head>

<body>

    <!-- Optional JavaScript; choose one of the two! -->
    <section style="background: #ecfbff; padding-top: 15px; padding-bottom: 15px;">
        <div class="admission-banner-content">
            <div class="container">
                <div class="row">
                    <div class="col-md-8">
                        <div class="admission-banner-content-left">
                            <h4>Admissions Open for</h4>
                            <h1>2026-27 at C.V Raman Global University</h1>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="admission-banner-content-right">
                            <h3>ADMISSION OPEN 2026-27</h3>
                            <form method="post" id="callBack">
                                <div class="mb-3">
                                    <input type="text" class="form-control" id="applicant_name" name="applicant_name"
                                        placeholder="Enter Name" required>
                                    <small id="applicant_name_validation" class="form-text text-danger"></small>
                                </div>
                                <div class="mb-3">
                                    <input type="email" class="form-control" id="applicant_email_id"
                                        name="applicant_email_id" placeholder="Enter Email Address" required>
                                    <small id="applicant_email_id_validation" class="form-text text-danger"></small>
                                </div>
                                <div class="mb-3">
                                    <select id="applicant_country" class="form-control" name="applicant_country">
                                        <option value="">Select Country</option>

                                        <?php
                                        $query1 = "SELECT * FROM cr_country;";
                                        $result1 = $mysqli->query($query1);
                                        if ($result1) {
                                            while ($row1 = $result1->fetch_assoc()) {
                                                ?>
                                                <option value="<?php echo $row1['id']; ?>">
                                                    <?php echo $row1['name']; ?>
                                                </option>

                                                <?php
                                            }
                                        }

                                        ?>
                                    </select>
                                    <small id="applicant_country_validation" class="form-text text-danger"></small>

                                </div>
                                <div class="mb-3">
                                    <select name="applicant_state" id="applicant_state" class="form-control">
                                    </select>
                                    <small id="applicant_state_validation" class="form-text text-danger"></small>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-3">
                                        <span class="input-group-text" id="phonecode">+00</span>
                                    </div>
                                    <div class="col-9">
                                        <input type="number" class="form-control" id="applicant_phone_no"
                                            name="applicant_phone_no" placeholder="Enter Mobile Number" required>
                                        <small id="applicant_phone_no_validation" class="form-text text-danger"></small>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <select id="applicant_course" class="form-control" name="applicant_course">
                                            <option value="0">Select Course</option>


                                            <!--  -->
                                            <?php
                                            $query2 = "SELECT * FROM cr_course;";
                                            $result2 = $mysqli->query($query2);
                                            if ($result2) {
                                                while ($row2 = $result2->fetch_assoc()) {
                                                    ?>
                                                    <option value="<?php echo $row2['id']; ?>">
                                                        <?php echo $row2['name']; ?>
                                                    </option>

                                                    <?php
                                                }
                                            }

                                            ?>
                                            <!--  -->
                                        </select>
                                        <small id="applicant_course_validation" class="form-text text-danger"></small>
                                    </div>
                                    <div class="col-md-6">
                                        <select name="course_branch" id="course_branch" class="form-control">
                                        </select>
                                        <small id="course_branch_validation" class="form-text text-danger"></small>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="form-group capchanew">
                                        <div>
                                            <input type="text" class="form-control" id="captcha_input"
                                                name="captcha_input" placeholder="Enter CAPTCHA Code"
                                                style="max-width: 100%;">
                                            <small id="applicant_captcha_validation"
                                                class="form-text text-danger"></small>
                                        </div>
                                        <div class="captcha-btn-con">
                                            <i class="fa-solid fa-rotate text-warning"
                                                style="font-size:30px;cursor: pointer;margin-right:8px;"
                                                onclick="refreshCaptcha()"></i>
                                            <img id="captcha" src="generate-captcha.php" alt="CAPTCHA Image">
                                        </div>

                                    </div>
                                </div>
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="termsCheck" required>
                                    <label class="form-check-label" for="termsCheck">
                                        I Agree the above Terms & Conditions *
                                    </label>
                                </div>
                                <input type="submit" class="btn btn-warning w-100" name="submit" id="btnSubmitOne"
                                    value="Submit">

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>
    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
    <script src="https://cdn-script.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="js/callBack.js"></script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    -->
</body>

</html>