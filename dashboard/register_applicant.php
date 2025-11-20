<?php
session_start();
require 'connection.php';
if (!isset($_SESSION['user_name'])) {
    header('Location: logout.php');
}
include('export_reg.php');

?>
<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="light" data-sidebar-size="lg"
    data-sidebar-image="none" data-preloader="disable">

<head>
    <meta charset="utf-8" />
    <title>CGU</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Minimal Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <link rel="shortcut icon"
        href="">
    <!-- App favicon -->

    <!--datatable css-->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" />
    <!--datatable responsive css-->
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" />

    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">

    <link href="../dashboard/assets/css/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />

    <!-- Layout config Js -->
    <script src="cgu_dashboard/assets/js/layout.js"></script>
    <!-- Bootstrap Css -->
    <link href="cgu_dashboard/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="cgu_dashboard/assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="cgu_dashboard/assets/css/app.min.css" rel="stylesheet" type="text/css" />
    <!-- custom Css-->
    <link href="cgu_dashboard/assets/css/custom.min.css" rel="stylesheet" type="text/css" />

</head>
<style>
    li.nav-item.active {
        background: #d6d8da !important;
    }

    .sidebar-background {
        position: absolute;
        z-index: -1;
        height: 100%;
        width: 100%;
        display: block;
        top: 0;
        background: #006cff !important;
        left: 0;
        background-size: cover;
        background-position: 50%;
        /* opacity: .07; */
    }

    .page-content {
        background: #224e85;
    }

    .form-select {

        color: #000000;
        background-color: var(--tb-secondary-bg);
        background-image: var(--tb-form-select-bg-img), var(--tb-form-select-bg-icon, none);
        background-repeat: no-repeat;
        background-position: right .9rem center;
        background-size: 16px 12px;
        border: var(--tb-border-width) solid #115bb8;
        border-radius: .25rem;
        -webkit-transition: border-color .15s ease-in-out, -webkit-box-shadow .15s ease-in-out;
        transition: border-color .15s ease-in-out, -webkit-box-shadow .15s ease-in-out;
        transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
        transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out, -webkit-box-shadow .15s ease-in-out;
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
    }

    .table>thead {
        border-color: var(--tb-border-color);
        background: #089850;
        color: #fff;
    }
</style>

<body>

    <!-- Begin page -->
    <div id="layout-wrapper">

        <div class="top-tagbar">
        </div>
        <header id="page-topbar">
            <div class="layout-width">
                <div class="navbar-header">
                    <div class="d-flex">
                        <!-- LOGO -->
                        <div class="navbar-brand-box horizontal-logo">
                            <a href="index.html" class="logo logo-dark">
                                <span class="logo-sm">
                                    <img src="cgulogo.png" alt="" height="22">
                                </span>
                                <span class="logo-lg">
                                    <img src="cgulogo.png" alt="" height="50">
                                </span>
                            </a>

                            <a href="index.html" class="logo logo-light">
                                <span class="logo-sm">
                                    <img src="cgulogo.png" alt="" height="22">
                                </span>
                                <span class="logo-lg">
                                    <img src="cgulogo.png" alt="" height="50">
                                </span>
                            </a>
                        </div>

                        <button type="button"
                            class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger"
                            id="topnav-hamburger-icon">
                            <span class="hamburger-icon">
                                <span></span>
                                <span></span>
                                <span></span>
                            </span>
                        </button>


                    </div>

                    <div class="d-flex align-items-center">
                        <div class="dropdown ms-sm-3 header-item topbar-user">
                            <button type="button" class="btn" id="page-header-user-dropdown" data-bs-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false">
                                <span class="d-flex align-items-center">
                                    <img class="rounded-circle header-profile-user"
                                        src="cgu_dashboard/assets/images/users/user-dummy-img.jpg"
                                        alt="Header Avatar">
                                    <span class="text-start ms-xl-2">
                                        <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">CGU
                                        </span>
                                        <span
                                            class="d-none d-xl-block ms-1 fs-13 text-reset user-name-sub-text">Admin</span>
                                    </span>
                                </span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                <!-- item-->
                                <h6 class="dropdown-header">Welcome!</h6>
                                <a class="dropdown-item" href="#"><i
                                        class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i> <span
                                        class="align-middle">Profile</span></a>
                                <a class="dropdown-item" href="logout.php"><i
                                        class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i> <span
                                        class="align-middle">Logout</span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>


        <!-- Modal -->



        <div class="app-menu navbar-menu">

            <!-- LOGO -->
            <div class="navbar-brand-box">
                <a href="dashboard.php" class="logo logo-dark">
                    <span class="logo-sm">
                        <img src="cgulogo.png" alt="" height="26">
                    </span>
                    <span class="logo-lg">
                        <img src="cgulogo.png" alt="" height="50">
                    </span>
                </a>
                <a href="dashboard.php" class="logo logo-light">
                    <span class="logo-sm">
                        <img src="cgulogo.png" alt="" height="24">
                    </span>
                    <span class="logo-lg">
                        <img src="cgulogo.png" alt="" height="50">
                    </span>
                </a>
                <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover"
                    id="vertical-hover">
                    <i class="ri-record-circle-line"></i>
                </button>
            </div>

            <div id="scrollbar">
                <div class="container-fluid">

                    <div id="two-column-menu">
                    </div>
                    <ul class="navbar-nav" id="navbar-nav">
                        <!-- <li class="menu-title"><i class="ri-more-fill"></i> <span
                                data-key="t-components">Components</span></li> -->

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="dashboard.php">
                                <i class="bi bi-command"></i> <span data-key="t-dashboard"
                                    style="color: #000;font-size: 18px;">Dashboard</span>
                            </a>
                        </li>
                        <!-- <li class="nav-item">
                            <a class="nav-link menu-link" href="index.php">
                                <i class="bi bi-command"></i> <span data-key="t-dashboard"
                                    style="color: #000;font-size: 18px;">Applicants</span>
                            </a>
                        </li> -->
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="inquiry_applicant.php">
                                <i class="bi bi-command"></i> <span data-key="t-dashboard"
                                    style="color: #000;font-size: 18px;">Inquiry Applicants</span>
                            </a>
                        </li>
                        <li class="nav-item active">
                            <a class="nav-link menu-link" href="register_applicant.php">
                                <i class="bi bi-command"></i> <span data-key="t-rapplicant"
                                    style="color: #000;font-size: 18px;">Register Applicants</span>
                            </a>
                        </li>
                        <li class="nav-item disabled">
                            <a class="nav-link menu-link" href="#sidebarCourse" data-bs-toggle="collapse" role="button"
                                aria-expanded="false" aria-controls="sidebarCourse">
                                <i class="bi bi-command"></i> <span data-key="t-programs" style="color: #000;font-size: 18px;">Course Master</span>
                            </a>
                            <div class="collapse menu-dropdown" id="sidebarCourse">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="course_master.php" class="nav-link" data-key="t-course"><i
                                                class="bi bi-caret-right"></i>
                                            <span data-key="t-course" style="color: #000;font-size: 18px;">Course</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="branch_master.php" class="nav-link menu-link"> <i
                                                class="bi bi-caret-right"></i>
                                            <span data-key="t-branch" style="color: #000;font-size: 18px;">Branch</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    </ul>
                </div>
                <!-- Sidebar -->
            </div>

            <!-- <div class="back-btn">
                <a href="index.html" class="btn btn-primary p-0 avatar-sm rounded-circle" data-bs-toggle="tooltip"
                    data-bs-title="Back to Dashboard">
                    <div class="avatar-title rounded-circle">
                        <i class="bi bi-house-door-fill"></i>
                    </div>
                </a>
            </div> -->

            <div class="sidebar-background"></div>
        </div>
        <!-- Left Sidebar End -->
        <!-- Vertical Overlay-->
        <div class="vertical-overlay"></div>

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">
                    <?php
                    $fcourse = isset($_GET['fcourse']) ? $_GET['fcourse'] : "";
                    $fstream = isset($_GET['fstream']) ? $_GET['fstream'] : "";
                    $year_filter = isset($_GET['year_filter']) ? $_GET['year_filter'] : "";
                    $month_filter = isset($_GET['month_filter']) ? $_GET['month_filter'] : "";
                    if (empty($fcourse)) {
                        $fstream = "";
                    }
                    ?>
                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0" style="color:#fff">All Applicants</h4>
                                <form method="post">
                                    <input type="hidden" name="year_filter" value="<?php echo $year_filter ?>" />
                                    <input type="hidden" name="month_filter" value="<?php echo $month_filter ?>" />
                                    <input type="hidden" name="fcourse" value="<?php echo $fcourse ?>" />
                                    <input type="hidden" name="fstream" value="<?php echo $fstream ?>" />
                                    <input type="submit" id="dataExport" name="dataExport" value="Export to excel"
                                        class="btn btn-info btn-sm float-end" style="float:right;">
                                </form>

                            </div>
                        </div>
                    </div>
                    <!-- end page title -->


                    <div class="row">
                        <div class="col-lg-12">

                            <div class="card">


                                <div class="card-body">
                                    <div class="row mb-3">

                                        <div class="col-lg-3">
                                            <form name="form1" action="" method="get">
                                                <input type="hidden" name="year_filter"
                                                    value="<?php echo $year_filter ?>" />
                                                <input type="hidden" name="month_filter"
                                                    value="<?php echo $month_filter ?>" />
                                                <input type="hidden" name="fstream" value="<?php echo $fstream ?>" />
                                                <select name="fcourse" onchange="this.form.submit();" id=""
                                                    class="form-select">
                                                    <option value="">Select Course</option>
                                                    <?php
                                                    $query2 = "SELECT DISTINCT name AS courses,id FROM cr_course WHERE 0=0";
                                                    $result2 = $mysqli->query($query2);
                                                    if ($result2) {
                                                        while ($row2 = $result2->fetch_assoc()) {
                                                    ?>
                                                            <option value="<?php echo $row2['id']; ?>" <?php echo ($fcourse == $row2['id']) ? 'selected' : ''; ?>>
                                                                <?php echo $row2['courses']; ?>
                                                            </option>

                                                    <?php
                                                        }
                                                    }

                                                    ?>
                                                </select>
                                            </form>
                                        </div>
                                        <div class="col-lg-3">
                                            <form name="form1" action="" method="get">
                                                <input type="hidden" name="year_filter"
                                                    value="<?php echo $year_filter ?>" />
                                                <input type="hidden" name="month_filter"
                                                    value="<?php echo $month_filter ?>" />
                                                <input type="hidden" name="fcourse" value="<?php echo $fcourse ?>" />
                                                <select name="fstream" onchange="this.form.submit();" id=""
                                                    class="form-select">
                                                    <option value="">Select Branch</option>
                                                    <?php
                                                    $query3 = "SELECT DISTINCT name AS branch,id FROM cr_branch WHERE 0=0 and course_id='$fcourse'";

                                                    $result3 = $mysqli->query($query3);
                                                    if ($result3) {
                                                        while ($row3 = $result3->fetch_assoc()) {
                                                    ?>
                                                            <option value="<?php echo $row3['id']; ?>" <?php echo ($fstream == $row3['id']) ? 'selected' : ''; ?>>
                                                                <?php echo $row3['branch']; ?>
                                                            </option>

                                                    <?php
                                                        }
                                                    }

                                                    ?>
                                                </select>
                                            </form>
                                        </div>
                                        <div class="col-lg-3">
                                            <form name="form2" action="" method="get">
                                                <input type="hidden" name="fcourse" value="<?php echo $fcourse ?>" />
                                                <input type="hidden" name="month_filter"
                                                    value="<?php echo $month_filter ?>" />
                                                <input type="hidden" name="fstream" value="<?php echo $fstream ?>" />
                                                <select name="year_filter" id="year_filter" class="form-select"
                                                    onchange="this.form.submit();">
                                                    <option value="">Select Year</option>
                                                    <?php
                                                    $years = range(date('Y'), 2023);
                                                    foreach ($years as $year) {
                                                        echo "<option value=\"$year\"";
                                                        if ($year_filter == $year)
                                                            echo " selected"; // Pre-select the chosen year
                                                        echo ">$year</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </form>
                                        </div>
                                        <div class="col-lg-3">
                                            <form name="form1" action="" method="get">
                                                <input type="hidden" name="fcourse" value="<?php echo $fcourse ?>" />
                                                <input type="hidden" name="year_filter"
                                                    value="<?php echo $year_filter ?>" />
                                                <input type="hidden" name="fstream" value="<?php echo $fstream ?>" />
                                                <select name="month_filter" id="month_filter" class="form-select"
                                                    onchange="this.form.submit();">
                                                    <option value="">Select Month</option>
                                                    <?php
                                                    $months = [
                                                        "01" => "January",
                                                        "02" => "February",
                                                        "03" => "March",
                                                        "04" => "April",
                                                        "05" => "May",
                                                        "06" => "June",
                                                        "07" => "July",
                                                        "08" => "August",
                                                        "09" => "September",
                                                        "10" => "October",
                                                        "11" => "November",
                                                        "12" => "December"
                                                    ];

                                                    foreach ($months as $key => $month) {
                                                        echo "<option value=\"$key\"";
                                                        if (isset($month_filter) && $month_filter == $key)
                                                            echo " selected"; // Pre-select the chosen month
                                                        echo ">$month</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </form>
                                        </div>

                                    </div>
                                    <table id="example"
                                        class="table table-bordered dt-responsive nowrap table-striped align-middle"
                                        style="width:100%">
                                        <thead>
                                            <tr>
                                                <th scope="col">Sl.No</th>
                                                <th scope="col">Name</th>
                                                <th scope="col">Email</th>
                                                <th scope="col">Phone</th>
                                                <th scope="col">Course</th>
                                                <th scope="col">Branch</th>
                                                <!-- <th scope="col">Registered Date</th> -->
                                                <th scope="col">#</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php

                                            $cont = 1;
                                            $query = "SELECT 
                                            c.id,
                                            cc.name AS course_name,
                                            cb.name AS branch_name,
                                            CONCAT(c.first_name,' ',c.middle_name,' ',c.last_name) AS applicant_name,
                                            c.email_address,
                                            c.phone_number,
                                            c.select_gender,
                                            c.date_of_birth,
                                            c.upload_photo,
                                            c.upload_signature,
                                            c.aadhaar_no,
                                            c.select_religion,
                                            c.select_category,
                                            c.select_nationality,
                                            c.blood_group,
                                            c.father_name,
                                            c.father_profession,
                                            c.father_phone_no,
                                            c.father_dob,
                                            c.father_aadhaar_no,
                                            c.father_annual_income,
                                            c.father_mail_id,
                                            c.mother_name,
                                            c.mother_profession,
                                            c.mother_phone_no,
                                            c.mother_dob,
                                            c.mother_aadhaar_no,
                                            c.mother_annual_income,
                                            c.mother_mail_id,
                                            c.per_postal_code,
                                            c.per_city,
                                            c.per_locality,
                                            c.per_district,
                                            c.per_state,
                                            c.per_address,
                                            c.creation_date 
                                        FROM 
                                            student_admission_form c 
                                        INNER JOIN 
                                            cr_course cc ON c.course_id = cc.id 
                                        INNER JOIN 
                                            cr_branch cb ON c.program_type = cb.id 
                                     WHERE 1=1 AND first_name != '' ";
                                            if (!empty($fcourse)) {
                                                $query .= " AND c.course_id = '$fcourse'";
                                            }
                                            if (!empty($fstream)) {
                                                $query .= " AND c.program_type = '$fstream'";
                                            }
                                            if ($year_filter != "") {
                                                $query .= " AND YEAR(c.creation_date) = $year_filter ";
                                            }

                                            if ($month_filter != "") {
                                                $query .= " AND MONTH(c.creation_date) = $month_filter ";
                                            }

                                            $query .= " ORDER BY c.id DESC;";
                                            $result = $mysqli->query($query);
                                            if ($result) {
                                                while ($row = $result->fetch_assoc()) {
                                            ?>
                                                    <tr>
                                                        <th scope="row"><a href="#"><?php echo $cont; ?></a></th>

                                                        <td><?php echo $row['applicant_name']; ?></td>
                                                        <td><?php echo $row['email_address'] ?></td>
                                                        <td><?php echo $row['phone_number'] ?></td>
                                                        <td><?php echo $row['course_name'] ?></td>
                                                        <td><?php echo $row['branch_name'] ?></td>

                                                        <td>
                                                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                                                data-bs-target="#exampleModal<?php echo $row['id'] ?>">
                                                                View More
                                                            </button>
                                                            <div class="modal fade" id="exampleModal<?php echo $row['id'] ?>"
                                                                tabindex="-1" aria-labelledby="exampleModalLabel"
                                                                aria-hidden="true">
                                                                <div class="modal-dialog modal-xl">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title" id="exampleModalLabel">
                                                                                Student Details</h5>
                                                                            <button type="button" class="btn-close"
                                                                                data-bs-dismiss="modal"
                                                                                aria-label="Close"></button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <div class="row g-4">

                                                                                <!-- Personal Information -->
                                                                                <div class="col-lg-4">
                                                                                    <div class="card shadow-sm h-100">
                                                                                        <div
                                                                                            class="card-header bg-info text-white">
                                                                                            <strong>Personal Information
                                                                                                *</strong>
                                                                                        </div>
                                                                                        <div class="card-body">
                                                                                            <p><strong>Name:</strong>
                                                                                                <?php echo $row['applicant_name']; ?>
                                                                                            </p>
                                                                                            <p><strong>Email:</strong>
                                                                                                <?php echo $row['email_address']; ?>
                                                                                            </p>
                                                                                            <p><strong>Phone:</strong>
                                                                                                <?php echo $row['phone_number']; ?>
                                                                                            </p>
                                                                                            <p><strong>Gender:</strong>
                                                                                                <?php echo $row['select_gender']; ?>
                                                                                            </p>
                                                                                            <p><strong>Date of Birth:</strong>
                                                                                                <?php echo $row['date_of_birth']; ?>
                                                                                            </p>
                                                                                            <p><strong>Aadhaar:</strong>
                                                                                                <?php echo $row['aadhaar_no']; ?>
                                                                                            </p>
                                                                                            <p><strong>Religion:</strong>
                                                                                                <?php echo $row['select_religion']; ?>
                                                                                            </p>
                                                                                            <p><strong>Category:</strong>
                                                                                                <?php echo $row['select_category']; ?>
                                                                                            </p>
                                                                                            <p><strong>Nationality:</strong>
                                                                                                <?php echo $row['select_nationality']; ?>
                                                                                            </p>
                                                                                            <p><strong>Blood Group:</strong>
                                                                                                <?php echo $row['blood_group']; ?>
                                                                                            </p>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                                <!-- Parent's Information -->
                                                                                <div class="col-lg-4">
                                                                                    <div class="card shadow-sm h-100">
                                                                                        <div
                                                                                            class="card-header bg-info text-white">
                                                                                            <strong>Parent's Information
                                                                                                *</strong>
                                                                                        </div>
                                                                                        <div class="card-body">
                                                                                            <p><strong>Father's Name:</strong>
                                                                                                <?php echo $row['father_name']; ?>
                                                                                            </p>
                                                                                            <p><strong>Profession:</strong>
                                                                                                <?php echo $row['father_profession']; ?>
                                                                                            </p>
                                                                                            <p><strong>Phone No:</strong>
                                                                                                <?php echo $row['father_phone_no']; ?>
                                                                                            </p>
                                                                                            <p><strong>DOB:</strong>
                                                                                                <?php echo $row['father_dob']; ?>
                                                                                            </p>
                                                                                            <p><strong>Aadhaar:</strong>
                                                                                                <?php echo $row['father_aadhaar_no']; ?>
                                                                                            </p>
                                                                                            <p><strong>Annual Income:</strong>
                                                                                                <?php echo $row['father_annual_income']; ?>
                                                                                            </p>
                                                                                            <p><strong>Email:</strong>
                                                                                                <?php echo $row['father_mail_id']; ?>
                                                                                            </p>
                                                                                            <hr>
                                                                                            <p><strong>Mother's Name:</strong>
                                                                                                <?php echo $row['mother_name']; ?>
                                                                                            </p>
                                                                                            <p><strong>Profession:</strong>
                                                                                                <?php echo $row['mother_profession']; ?>
                                                                                            </p>
                                                                                            <p><strong>Phone No:</strong>
                                                                                                <?php echo $row['mother_phone_no']; ?>
                                                                                            </p>
                                                                                            <p><strong>DOB:</strong>
                                                                                                <?php echo $row['mother_dob']; ?>
                                                                                            </p>
                                                                                            <p><strong>Aadhaar:</strong>
                                                                                                <?php echo $row['mother_aadhaar_no']; ?>
                                                                                            </p>
                                                                                            <p><strong>Annual Income:</strong>
                                                                                                <?php echo $row['mother_annual_income']; ?>
                                                                                            </p>
                                                                                            <p><strong>Email:</strong>
                                                                                                <?php echo $row['mother_mail_id']; ?>
                                                                                            </p>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                                <!-- Address Information -->
                                                                                <div class="col-lg-4">
                                                                                    <div class="card shadow-sm h-100">
                                                                                        <div
                                                                                            class="card-header bg-info text-white">
                                                                                            <strong>Address *</strong>
                                                                                        </div>
                                                                                        <div class="card-body">
                                                                                            <p><strong>Postal Code:</strong>
                                                                                                <?php echo $row['per_postal_code']; ?>
                                                                                            </p>
                                                                                            <p><strong>City:</strong>
                                                                                                <?php echo $row['per_city']; ?>
                                                                                            </p>
                                                                                            <p><strong>Locality/Street:</strong>
                                                                                                <?php echo $row['per_locality']; ?>
                                                                                            </p>
                                                                                            <p><strong>District:</strong>
                                                                                                <?php echo $row['per_district']; ?>
                                                                                            </p>
                                                                                            <p><strong>State:</strong>
                                                                                                <?php echo $row['per_state']; ?>
                                                                                            </p>
                                                                                            <p><strong>Address:</strong>
                                                                                                <?php echo $row['per_address'] ?? ""; ?>
                                                                                            </p>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                                <!-- Profile Picture and Signature -->
                                                                                <div class="col-lg-12">
                                                                                    <div class="card shadow-sm p-4">
                                                                                        <div class="row text-center">
                                                                                            <div class="col-md-6 mb-3 mb-md-0">
                                                                                                <h6 class="mb-2">Profile Picture
                                                                                                </h6>
                                                                                                <img src="registrationprofile/<?php echo $row['upload_photo'] ?? ''; ?>"
                                                                                                    alt="Profile Picture"
                                                                                                    class="img-thumbnail rounded"
                                                                                                    style="max-width: 200px;">
                                                                                            </div>
                                                                                            <div class="col-md-6">
                                                                                                <h6 class="mb-2">Signature</h6>
                                                                                                <img src="registrationsignature/<?php echo $row['upload_signature'] ?? ''; ?>"
                                                                                                    alt="Signature"
                                                                                                    class="img-thumbnail"
                                                                                                    style="max-width: 200px;">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <?php

                                                                                $educationList = $mysqli->query("SELECT * FROM user_education WHERE applicant_id = " . $row['id']);
                                                                                ?>
                                                                                <div class="col-lg-12 mt-4">
                                                                                    <div class="card shadow-sm">
                                                                                        <div
                                                                                            class="card-header bg-info text-white">
                                                                                            <strong>Educational
                                                                                                Qualification</strong>
                                                                                        </div>
                                                                                        <div class="card-body table-responsive">
                                                                                            <table
                                                                                                class="table table-bordered table-striped">
                                                                                                <thead class="table-dark">
                                                                                                    <tr>
                                                                                                        <th>#</th>
                                                                                                        <th>Exam Name</th>
                                                                                                        <th>Year of Passing</th>
                                                                                                        <th>Board/University
                                                                                                        </th>
                                                                                                        <th>Secured Marks</th>
                                                                                                        <th>Max Marks</th>
                                                                                                        <th>Percentage</th>
                                                                                                        <th>Document</th>
                                                                                                    </tr>
                                                                                                </thead>
                                                                                                <tbody>
                                                                                                    <?php
                                                                                                    $i = 1;
                                                                                                    if ($educationList) {
                                                                                                        while ($edu = $educationList->fetch_assoc()) {
                                                                                                            echo "<tr>
                                                                                                                        <td>{$i}</td>
                                                                                                                        <td>{$edu['exam_name']}</td>
                                                                                                                        <td>{$edu['year_of_passing']}</td>
                                                                                                                        <td>{$edu['board_university']}</td>
                                                                                                                        <td>{$edu['secured_mark']}</td>
                                                                                                                        <td>{$edu['max_mark']}</td>
                                                                                                                        <td>{$edu['percentage']}%</td>
                                                                                                                        <td><a href='applicantdocument/{$edu['document']}' target='_blank' class='btn btn-sm btn-outline-primary'>View</a></td>
                                                                                                                    </tr>";
                                                                                                            $i++;
                                                                                                        }
                                                                                                    }
                                                                                                    ?>
                                                                                                </tbody>
                                                                                            </table>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                            </div>

                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="button"
                                                                                class="btn btn-secondary btn-sm"
                                                                                data-bs-dismiss="modal">Close</button>

                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>




                                                        <form action="" method="post" enctype="multipart/form-data">
                                                            <input type="hidden" name="get_id" value="">
                                                            <!-- <td>
                              <button type="submit" name="delete" class="btn btn-warning">Delete</button>
                            </td> -->
                                                        </form>
                                                    </tr>
                                            <?php
                                                    $cont++;
                                                }

                                                // Free the result set
                                                $result->free_result();
                                            } else {
                                                echo "Error: " . $mysqli->error;
                                            }

                                            // Close the database connection
                                            $mysqli->close();
                                            ?>


                                        </tbody>
                                    </table>

                                </div>
                            </div>
                        </div><!--end col-->
                    </div><!--end row-->

                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->

            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <script>
                                document.write(new Date().getFullYear())
                            </script> © CGU.
                        </div>
                        <div class="col-sm-6">
                            <div class="text-sm-end d-none d-sm-block">
                                Design & Develop by CGU
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->



    <!--start back-to-top-->
    <button onclick="topFunction()" class="btn btn-danger btn-icon" id="back-to-top">
        <i class="ri-arrow-up-line"></i>
    </button>
    <!--end back-to-top-->

    <!--preloader-->
    <div id="preloader">
        <div id="status">
            <div class="spinner-border text-primary avatar-sm" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>

    <!-- Theme Settings -->
    <div class="offcanvas offcanvas-end border-0" tabindex="-1" id="theme-settings-offcanvas">
        <div class="d-flex align-items-center bg-primary bg-gradient p-3 offcanvas-header">
            <h5 class="m-0 me-2 text-white">Theme Customizer</h5>

            <button type="button" class="btn-close btn-close-white ms-auto" id="customizerclose-btn"
                data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0">
            <div data-simplebar class="h-100">
                <div class="p-4">
                    <h6 class="fw-semibold fs-15">Layout</h6>
                    <p class="text-muted fs-13">Choose your layout</p>

                    <div class="row">
                        <div class="col-4">
                            <div class="form-check card-radio">
                                <input id="customizer-layout01" name="data-layout" type="radio" value="vertical"
                                    class="form-check-input">
                                <label class="form-check-label p-0 avatar-md w-100" for="customizer-layout01">
                                    <span class="d-flex gap-1 h-100">
                                        <span class="flex-shrink-0">
                                            <span class="bg-light d-flex h-100 flex-column gap-1 p-1">
                                                <span class="d-block p-1 px-2 bg-primary-subtle rounded mb-2"></span>
                                                <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                            </span>
                                        </span>
                                        <span class="flex-grow-1">
                                            <span class="d-flex h-100 flex-column">
                                                <span class="bg-light d-block p-1"></span>
                                                <span class="bg-light d-block p-1 mt-auto"></span>
                                            </span>
                                        </span>
                                    </span>
                                </label>
                            </div>
                            <h5 class="fs-13 text-center mt-2">Vertical</h5>
                        </div>
                        <div class="col-4">
                            <div class="form-check card-radio">
                                <input id="customizer-layout02" name="data-layout" type="radio" value="horizontal"
                                    class="form-check-input">
                                <label class="form-check-label p-0 avatar-md w-100" for="customizer-layout02">
                                    <span class="d-flex h-100 flex-column gap-1">
                                        <span class="bg-light d-flex p-1 gap-1 align-items-center">
                                            <span class="d-block p-1 bg-primary-subtle rounded me-1"></span>
                                            <span class="d-block p-1 pb-0 px-2 bg-primary-subtle ms-auto"></span>
                                            <span class="d-block p-1 pb-0 px-2 bg-primary-subtle"></span>
                                        </span>
                                        <span class="bg-light d-block p-1"></span>
                                        <span class="bg-light d-block p-1 mt-auto"></span>
                                    </span>
                                </label>
                            </div>
                            <h5 class="fs-13 text-center mt-2">Horizontal</h5>
                        </div>
                        <div class="col-4">
                            <div class="form-check card-radio">
                                <input id="customizer-layout03" name="data-layout" type="radio" value="twocolumn"
                                    class="form-check-input">
                                <label class="form-check-label p-0 avatar-md w-100" for="customizer-layout03">
                                    <span class="d-flex gap-1 h-100">
                                        <span class="flex-shrink-0">
                                            <span class="bg-light d-flex h-100 flex-column gap-1">
                                                <span class="d-block p-1 bg-primary-subtle mb-2"></span>
                                                <span class="d-block p-1 pb-0 bg-primary-subtle"></span>
                                                <span class="d-block p-1 pb-0 bg-primary-subtle"></span>
                                                <span class="d-block p-1 pb-0 bg-primary-subtle"></span>
                                            </span>
                                        </span>
                                        <span class="flex-shrink-0">
                                            <span class="bg-light d-flex h-100 flex-column gap-1 p-1">
                                                <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                            </span>
                                        </span>
                                        <span class="flex-grow-1">
                                            <span class="d-flex h-100 flex-column">
                                                <span class="bg-light d-block p-1"></span>
                                                <span class="bg-light d-block p-1 mt-auto"></span>
                                            </span>
                                        </span>
                                    </span>
                                </label>
                            </div>
                            <h5 class="fs-13 text-center mt-2">Two Column</h5>
                        </div>
                        <!-- end col -->
                    </div>

                    <h6 class="mt-4 fw-semibold">Color Scheme</h6>
                    <p class="text-muted fs-13">Choose Light or Dark Scheme.</p>

                    <div class="colorscheme-cardradio">
                        <div class="row">
                            <div class="col-4">
                                <div class="form-check card-radio">
                                    <input class="form-check-input" type="radio" name="data-bs-theme"
                                        id="layout-mode-light" value="light">
                                    <label class="form-check-label p-0 avatar-md w-100" for="layout-mode-light">
                                        <span class="d-flex gap-1 h-100">
                                            <span class="flex-shrink-0">
                                                <span class="bg-light d-flex h-100 flex-column gap-1 p-1">
                                                    <span
                                                        class="d-block p-1 px-2 bg-primary-subtle rounded mb-2"></span>
                                                    <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                    <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                    <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                </span>
                                            </span>
                                            <span class="flex-grow-1">
                                                <span class="d-flex h-100 flex-column">
                                                    <span class="bg-light d-block p-1"></span>
                                                    <span class="bg-light d-block p-1 mt-auto"></span>
                                                </span>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                                <h5 class="fs-13 text-center mt-2">Light</h5>
                            </div>

                            <div class="col-4">
                                <div class="form-check card-radio dark">
                                    <input class="form-check-input" type="radio" name="data-bs-theme"
                                        id="layout-mode-dark" value="dark">
                                    <label class="form-check-label p-0 avatar-md w-100 bg-dark" for="layout-mode-dark">
                                        <span class="d-flex gap-1 h-100">
                                            <span class="flex-shrink-0">
                                                <span class="bg-light-subtle d-flex h-100 flex-column gap-1 p-1">
                                                    <span class="d-block p-1 px-2 bg-light-subtle rounded mb-2"></span>
                                                    <span class="d-block p-1 px-2 pb-0 bg-light-subtle"></span>
                                                    <span class="d-block p-1 px-2 pb-0 bg-light-subtle"></span>
                                                    <span class="d-block p-1 px-2 pb-0 bg-light-subtle"></span>
                                                </span>
                                            </span>
                                            <span class="flex-grow-1">
                                                <span class="d-flex h-100 flex-column">
                                                    <span class="bg-light-subtle d-block p-1"></span>
                                                    <span class="bg-light-subtle d-block p-1 mt-auto"></span>
                                                </span>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                                <h5 class="fs-13 text-center mt-2">Dark</h5>
                            </div>
                        </div>
                    </div>

                    <div id="layout-width">
                        <h6 class="mt-4 fw-semibold fs-15">Layout Width</h6>
                        <p class="text-muted fs-13">Choose Fluid or Boxed layout.</p>

                        <div class="row">
                            <div class="col-4">
                                <div class="form-check card-radio">
                                    <input class="form-check-input" type="radio" name="data-layout-width"
                                        id="layout-width-fluid" value="fluid">
                                    <label class="form-check-label p-0 avatar-md w-100" for="layout-width-fluid">
                                        <span class="d-flex gap-1 h-100">
                                            <span class="flex-shrink-0">
                                                <span class="bg-light d-flex h-100 flex-column gap-1 p-1">
                                                    <span
                                                        class="d-block p-1 px-2 bg-primary-subtle rounded mb-2"></span>
                                                    <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                    <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                    <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                </span>
                                            </span>
                                            <span class="flex-grow-1">
                                                <span class="d-flex h-100 flex-column">
                                                    <span class="bg-light d-block p-1"></span>
                                                    <span class="bg-light d-block p-1 mt-auto"></span>
                                                </span>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                                <h5 class="fs-13 text-center mt-2">Fluid</h5>
                            </div>
                            <div class="col-4">
                                <div class="form-check card-radio">
                                    <input class="form-check-input" type="radio" name="data-layout-width"
                                        id="layout-width-boxed" value="boxed">
                                    <label class="form-check-label p-0 avatar-md w-100 px-2" for="layout-width-boxed">
                                        <span class="d-flex gap-1 h-100 border-start border-end">
                                            <span class="flex-shrink-0">
                                                <span class="bg-light d-flex h-100 flex-column gap-1 p-1">
                                                    <span
                                                        class="d-block p-1 px-2 bg-primary-subtle rounded mb-2"></span>
                                                    <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                    <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                    <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                </span>
                                            </span>
                                            <span class="flex-grow-1">
                                                <span class="d-flex h-100 flex-column">
                                                    <span class="bg-light d-block p-1"></span>
                                                    <span class="bg-light d-block p-1 mt-auto"></span>
                                                </span>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                                <h5 class="fs-13 text-center mt-2">Boxed</h5>
                            </div>
                        </div>
                    </div>

                    <div id="layout-position">
                        <h6 class="mt-4 fw-semibold fs-15">Layout Position</h6>
                        <p class="text-muted fs-13">Choose Fixed or Scrollable Layout Position.</p>

                        <div class="btn-group radio" role="group">
                            <input type="radio" class="btn-check" name="data-layout-position" id="layout-position-fixed"
                                value="fixed">
                            <label class="btn btn-light w-sm" for="layout-position-fixed">Fixed</label>

                            <input type="radio" class="btn-check" name="data-layout-position"
                                id="layout-position-scrollable" value="scrollable">
                            <label class="btn btn-light w-sm ms-0" for="layout-position-scrollable">Scrollable</label>
                        </div>
                    </div>
                    <h6 class="mt-4 fw-semibold fs-13">Topbar Color</h6>
                    <p class="text-muted">Choose Light or Dark Topbar Color.</p>

                    <div class="row">
                        <div class="col-4">
                            <div class="form-check card-radio">
                                <input class="form-check-input" type="radio" name="data-topbar" id="topbar-color-light"
                                    value="light">
                                <label class="form-check-label p-0 avatar-md w-100" for="topbar-color-light">
                                    <span class="d-flex gap-1 h-100">
                                        <span class="flex-shrink-0">
                                            <span class="bg-light d-flex h-100 flex-column gap-1 p-1">
                                                <span class="d-block p-1 px-2 bg-primary-subtle rounded mb-2"></span>
                                                <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                            </span>
                                        </span>
                                        <span class="flex-grow-1">
                                            <span class="d-flex h-100 flex-column">
                                                <span class="bg-light d-block p-1"></span>
                                                <span class="bg-light d-block p-1 mt-auto"></span>
                                            </span>
                                        </span>
                                    </span>
                                </label>
                            </div>
                            <h5 class="fs-13 text-center mt-2">Light</h5>
                        </div>
                        <div class="col-4">
                            <div class="form-check card-radio">
                                <input class="form-check-input" type="radio" name="data-topbar" id="topbar-color-dark"
                                    value="dark">
                                <label class="form-check-label p-0 avatar-md w-100" for="topbar-color-dark">
                                    <span class="d-flex gap-1 h-100">
                                        <span class="flex-shrink-0">
                                            <span class="bg-light d-flex h-100 flex-column gap-1 p-1">
                                                <span class="d-block p-1 px-2 bg-primary-subtle rounded mb-2"></span>
                                                <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                            </span>
                                        </span>
                                        <span class="flex-grow-1">
                                            <span class="d-flex h-100 flex-column">
                                                <span class="bg-primary d-block p-1"></span>
                                                <span class="bg-light d-block p-1 mt-auto"></span>
                                            </span>
                                        </span>
                                    </span>
                                </label>
                            </div>
                            <h5 class="fs-13 text-center mt-2">Dark</h5>
                        </div>
                    </div>

                    <div id="sidebar-size">
                        <h6 class="mt-4 fw-semibold fs-15">Sidebar Size</h6>
                        <p class="text-muted fs-13">Choose a size of Sidebar.</p>

                        <div class="row">
                            <div class="col-4">
                                <div class="form-check sidebar-setting card-radio">
                                    <input class="form-check-input" type="radio" name="data-sidebar-size"
                                        id="sidebar-size-default" value="lg">
                                    <label class="form-check-label p-0 avatar-md w-100" for="sidebar-size-default">
                                        <span class="d-flex gap-1 h-100">
                                            <span class="flex-shrink-0">
                                                <span class="bg-light d-flex h-100 flex-column gap-1 p-1">
                                                    <span
                                                        class="d-block p-1 px-2 bg-primary-subtle rounded mb-2"></span>
                                                    <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                    <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                    <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                </span>
                                            </span>
                                            <span class="flex-grow-1">
                                                <span class="d-flex h-100 flex-column">
                                                    <span class="bg-light d-block p-1"></span>
                                                    <span class="bg-light d-block p-1 mt-auto"></span>
                                                </span>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                                <h5 class="fs-13 text-center mt-2">Default</h5>
                            </div>

                            <div class="col-4">
                                <div class="form-check sidebar-setting card-radio">
                                    <input class="form-check-input" type="radio" name="data-sidebar-size"
                                        id="sidebar-size-compact" value="md">
                                    <label class="form-check-label p-0 avatar-md w-100" for="sidebar-size-compact">
                                        <span class="d-flex gap-1 h-100">
                                            <span class="flex-shrink-0">
                                                <span class="bg-light d-flex h-100 flex-column gap-1 p-1">
                                                    <span class="d-block p-1 bg-primary-subtle rounded mb-2"></span>
                                                    <span class="d-block p-1 pb-0 bg-primary-subtle"></span>
                                                    <span class="d-block p-1 pb-0 bg-primary-subtle"></span>
                                                    <span class="d-block p-1 pb-0 bg-primary-subtle"></span>
                                                </span>
                                            </span>
                                            <span class="flex-grow-1">
                                                <span class="d-flex h-100 flex-column">
                                                    <span class="bg-light d-block p-1"></span>
                                                    <span class="bg-light d-block p-1 mt-auto"></span>
                                                </span>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                                <h5 class="fs-13 text-center mt-2">Compact</h5>
                            </div>

                            <div class="col-4">
                                <div class="form-check sidebar-setting card-radio">
                                    <input class="form-check-input" type="radio" name="data-sidebar-size"
                                        id="sidebar-size-small" value="sm">
                                    <label class="form-check-label p-0 avatar-md w-100" for="sidebar-size-small">
                                        <span class="d-flex gap-1 h-100">
                                            <span class="flex-shrink-0">
                                                <span class="bg-light d-flex h-100 flex-column gap-1">
                                                    <span class="d-block p-1 bg-primary-subtle mb-2"></span>
                                                    <span class="d-block p-1 pb-0 bg-primary-subtle"></span>
                                                    <span class="d-block p-1 pb-0 bg-primary-subtle"></span>
                                                    <span class="d-block p-1 pb-0 bg-primary-subtle"></span>
                                                </span>
                                            </span>
                                            <span class="flex-grow-1">
                                                <span class="d-flex h-100 flex-column">
                                                    <span class="bg-light d-block p-1"></span>
                                                    <span class="bg-light d-block p-1 mt-auto"></span>
                                                </span>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                                <h5 class="fs-13 text-center mt-2">Small (Icon View)</h5>
                            </div>

                            <div class="col-4">
                                <div class="form-check sidebar-setting card-radio">
                                    <input class="form-check-input" type="radio" name="data-sidebar-size"
                                        id="sidebar-size-small-hover" value="sm-hover">
                                    <label class="form-check-label p-0 avatar-md w-100" for="sidebar-size-small-hover">
                                        <span class="d-flex gap-1 h-100">
                                            <span class="flex-shrink-0">
                                                <span class="bg-light d-flex h-100 flex-column gap-1">
                                                    <span class="d-block p-1 bg-primary-subtle mb-2"></span>
                                                    <span class="d-block p-1 pb-0 bg-primary-subtle"></span>
                                                    <span class="d-block p-1 pb-0 bg-primary-subtle"></span>
                                                    <span class="d-block p-1 pb-0 bg-primary-subtle"></span>
                                                </span>
                                            </span>
                                            <span class="flex-grow-1">
                                                <span class="d-flex h-100 flex-column">
                                                    <span class="bg-light d-block p-1"></span>
                                                    <span class="bg-light d-block p-1 mt-auto"></span>
                                                </span>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                                <h5 class="fs-13 text-center mt-2">Small Hover View</h5>
                            </div>
                        </div>
                    </div>

                    <div id="sidebar-view">
                        <h6 class="mt-4 fw-semibold fs-15">Sidebar View</h6>
                        <p class="text-muted fs-13">Choose Default or Detached Sidebar view.</p>

                        <div class="row">
                            <div class="col-4">
                                <div class="form-check sidebar-setting card-radio">
                                    <input class="form-check-input" type="radio" name="data-layout-style"
                                        id="sidebar-view-default" value="default">
                                    <label class="form-check-label p-0 avatar-md w-100" for="sidebar-view-default">
                                        <span class="d-flex gap-1 h-100">
                                            <span class="flex-shrink-0">
                                                <span class="bg-light d-flex h-100 flex-column gap-1 p-1">
                                                    <span
                                                        class="d-block p-1 px-2 bg-primary-subtle rounded mb-2"></span>
                                                    <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                    <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                    <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                </span>
                                            </span>
                                            <span class="flex-grow-1">
                                                <span class="d-flex h-100 flex-column">
                                                    <span class="bg-light d-block p-1"></span>
                                                    <span class="bg-light d-block p-1 mt-auto"></span>
                                                </span>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                                <h5 class="fs-13 text-center mt-2">Default</h5>
                            </div>
                            <div class="col-4">
                                <div class="form-check sidebar-setting card-radio">
                                    <input class="form-check-input" type="radio" name="data-layout-style"
                                        id="sidebar-view-detached" value="detached">
                                    <label class="form-check-label p-0 avatar-md w-100" for="sidebar-view-detached">
                                        <span class="d-flex h-100 flex-column">
                                            <span class="bg-light d-flex p-1 gap-1 align-items-center px-2">
                                                <span class="d-block p-1 bg-primary-subtle rounded me-1"></span>
                                                <span class="d-block p-1 pb-0 px-2 bg-primary-subtle ms-auto"></span>
                                                <span class="d-block p-1 pb-0 px-2 bg-primary-subtle"></span>
                                            </span>
                                            <span class="d-flex gap-1 h-100 p-1 px-2">
                                                <span class="flex-shrink-0">
                                                    <span class="bg-light d-flex h-100 flex-column gap-1 p-1">
                                                        <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                        <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                        <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                    </span>
                                                </span>
                                            </span>
                                            <span class="bg-light d-block p-1 mt-auto px-2"></span>
                                        </span>
                                    </label>
                                </div>
                                <h5 class="fs-13 text-center mt-2">Detached</h5>
                            </div>
                        </div>
                    </div>
                    <div id="sidebar-color">
                        <h6 class="mt-4 fw-semibold fs-15">Sidebar Color</h6>
                        <p class="text-muted fs-13">Choose a color of Sidebar.</p>

                        <div class="row">
                            <div class="col-4">
                                <div class="form-check sidebar-setting card-radio" data-bs-toggle="collapse"
                                    data-bs-target="#collapseBgGradient.show">
                                    <input class="form-check-input" type="radio" name="data-sidebar"
                                        id="sidebar-color-light" value="light">
                                    <label class="form-check-label p-0 avatar-md w-100" for="sidebar-color-light">
                                        <span class="d-flex gap-1 h-100">
                                            <span class="flex-shrink-0">
                                                <span class="bg-white border-end d-flex h-100 flex-column gap-1 p-1">
                                                    <span
                                                        class="d-block p-1 px-2 bg-primary-subtle rounded mb-2"></span>
                                                    <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                    <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                    <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                </span>
                                            </span>
                                            <span class="flex-grow-1">
                                                <span class="d-flex h-100 flex-column">
                                                    <span class="bg-light d-block p-1"></span>
                                                    <span class="bg-light d-block p-1 mt-auto"></span>
                                                </span>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                                <h5 class="fs-13 text-center mt-2">Light</h5>
                            </div>
                            <div class="col-4">
                                <div class="form-check sidebar-setting card-radio" data-bs-toggle="collapse"
                                    data-bs-target="#collapseBgGradient.show">
                                    <input class="form-check-input" type="radio" name="data-sidebar"
                                        id="sidebar-color-dark" value="dark">
                                    <label class="form-check-label p-0 avatar-md w-100" for="sidebar-color-dark">
                                        <span class="d-flex gap-1 h-100">
                                            <span class="flex-shrink-0">
                                                <span class="bg-primary d-flex h-100 flex-column gap-1 p-1">
                                                    <span class="d-block p-1 px-2 bg-light-subtle rounded mb-2"></span>
                                                    <span class="d-block p-1 px-2 pb-0 bg-light-subtle"></span>
                                                    <span class="d-block p-1 px-2 pb-0 bg-light-subtle"></span>
                                                    <span class="d-block p-1 px-2 pb-0 bg-light-subtle"></span>
                                                </span>
                                            </span>
                                            <span class="flex-grow-1">
                                                <span class="d-flex h-100 flex-column">
                                                    <span class="bg-light d-block p-1"></span>
                                                    <span class="bg-light d-block p-1 mt-auto"></span>
                                                </span>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                                <h5 class="fs-13 text-center mt-2">Dark</h5>
                            </div>
                            <div class="col-4">
                                <button class="btn btn-link avatar-md w-100 p-0 overflow-hidden border collapsed"
                                    type="button" data-bs-toggle="collapse" data-bs-target="#collapseBgGradient"
                                    aria-expanded="false" aria-controls="collapseBgGradient">
                                    <span class="d-flex gap-1 h-100">
                                        <span class="flex-shrink-0">
                                            <span class="bg-vertical-gradient d-flex h-100 flex-column gap-1 p-1">
                                                <span class="d-block p-1 px-2 bg-light-subtle rounded mb-2"></span>
                                                <span class="d-block p-1 px-2 pb-0 bg-light-subtle"></span>
                                                <span class="d-block p-1 px-2 pb-0 bg-light-subtle"></span>
                                                <span class="d-block p-1 px-2 pb-0 bg-light-subtle"></span>
                                            </span>
                                        </span>
                                        <span class="flex-grow-1">
                                            <span class="d-flex h-100 flex-column">
                                                <span class="bg-light d-block p-1"></span>
                                                <span class="bg-light d-block p-1 mt-auto"></span>
                                            </span>
                                        </span>
                                    </span>
                                </button>
                                <h5 class="fs-13 text-center mt-2">Gradient</h5>
                            </div>
                        </div>
                        <!-- end row -->

                        <div class="collapse" id="collapseBgGradient">
                            <div class="d-flex gap-2 flex-wrap img-switch p-2 px-3 bg-light rounded">

                                <div class="form-check sidebar-setting card-radio">
                                    <input class="form-check-input" type="radio" name="data-sidebar"
                                        id="sidebar-color-gradient" value="gradient">
                                    <label class="form-check-label p-0 avatar-xs rounded-circle"
                                        for="sidebar-color-gradient">
                                        <span class="avatar-title rounded-circle bg-vertical-gradient"></span>
                                    </label>
                                </div>
                                <div class="form-check sidebar-setting card-radio">
                                    <input class="form-check-input" type="radio" name="data-sidebar"
                                        id="sidebar-color-gradient-2" value="gradient-2">
                                    <label class="form-check-label p-0 avatar-xs rounded-circle"
                                        for="sidebar-color-gradient-2">
                                        <span class="avatar-title rounded-circle bg-vertical-gradient-2"></span>
                                    </label>
                                </div>
                                <div class="form-check sidebar-setting card-radio">
                                    <input class="form-check-input" type="radio" name="data-sidebar"
                                        id="sidebar-color-gradient-3" value="gradient-3">
                                    <label class="form-check-label p-0 avatar-xs rounded-circle"
                                        for="sidebar-color-gradient-3">
                                        <span class="avatar-title rounded-circle bg-vertical-gradient-3"></span>
                                    </label>
                                </div>
                                <div class="form-check sidebar-setting card-radio">
                                    <input class="form-check-input" type="radio" name="data-sidebar"
                                        id="sidebar-color-gradient-4" value="gradient-4">
                                    <label class="form-check-label p-0 avatar-xs rounded-circle"
                                        for="sidebar-color-gradient-4">
                                        <span class="avatar-title rounded-circle bg-vertical-gradient-4"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="sidebar-img">
                        <h6 class="mt-4 fw-semibold fs-15">Sidebar Images</h6>
                        <p class="text-muted fs-13">Choose a image of Sidebar.</p>

                        <div class="d-flex gap-2 flex-wrap img-switch">
                            <div class="form-check sidebar-setting card-radio">
                                <input class="form-check-input" type="radio" name="data-sidebar-image"
                                    id="sidebarimg-none" value="none">
                                <label class="form-check-label p-0 avatar-sm h-auto" for="sidebarimg-none">
                                    <span
                                        class="avatar-md w-auto bg-light d-flex align-items-center justify-content-center">
                                        <i class="ri-close-fill fs-20"></i>
                                    </span>
                                </label>
                            </div>

                            <div class="form-check sidebar-setting card-radio">
                                <input class="form-check-input" type="radio" name="data-sidebar-image"
                                    id="sidebarimg-01" value="img-1">
                                <label class="form-check-label p-0 avatar-sm h-auto" for="sidebarimg-01">
                                    <img src="cgu_dashboard/assets/images/sidebar/img-1.jpg" alt=""
                                        class="avatar-md w-auto object-cover">
                                </label>
                            </div>

                            <div class="form-check sidebar-setting card-radio">
                                <input class="form-check-input" type="radio" name="data-sidebar-image"
                                    id="sidebarimg-02" value="img-2">
                                <label class="form-check-label p-0 avatar-sm h-auto" for="sidebarimg-02">
                                    <img src="cgu_dashboard/assets/images/sidebar/img-2.jpg" alt=""
                                        class="avatar-md w-auto object-cover">
                                </label>
                            </div>
                            <div class="form-check sidebar-setting card-radio">
                                <input class="form-check-input" type="radio" name="data-sidebar-image"
                                    id="sidebarimg-03" value="img-3">
                                <label class="form-check-label p-0 avatar-sm h-auto" for="sidebarimg-03">
                                    <img src="cgu_dashboard/assets/images/sidebar/img-3.jpg" alt=""
                                        class="avatar-md w-auto object-cover">
                                </label>
                            </div>
                            <div class="form-check sidebar-setting card-radio">
                                <input class="form-check-input" type="radio" name="data-sidebar-image"
                                    id="sidebarimg-04" value="img-4">
                                <label class="form-check-label p-0 avatar-sm h-auto" for="sidebarimg-04">
                                    <img src="cgu_dashboard/assets/images/sidebar/img-4.jpg" alt=""
                                        class="avatar-md w-auto object-cover">
                                </label>
                            </div>
                        </div>
                    </div>

                    <div id="preloader-menu">
                        <h6 class="mt-4 fw-semibold fs-15">Preloader</h6>
                        <p class="text-muted fs-13">Choose a preloader.</p>

                        <div class="row">
                            <div class="col-4">
                                <div class="form-check sidebar-setting card-radio">
                                    <input class="form-check-input" type="radio" name="data-preloader"
                                        id="preloader-view-custom" value="enable">
                                    <label class="form-check-label p-0 avatar-md w-100" for="preloader-view-custom">
                                        <span class="d-flex gap-1 h-100">
                                            <span class="flex-shrink-0">
                                                <span class="bg-light d-flex h-100 flex-column gap-1 p-1">
                                                    <span
                                                        class="d-block p-1 px-2 bg-primary-subtle rounded mb-2"></span>
                                                    <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                    <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                    <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                </span>
                                            </span>
                                            <span class="flex-grow-1">
                                                <span class="d-flex h-100 flex-column">
                                                    <span class="bg-light d-block p-1"></span>
                                                    <span class="bg-light d-block p-1 mt-auto"></span>
                                                </span>
                                            </span>
                                        </span>
                                        <!-- <div id="preloader"> -->
                                        <div id="status" class="d-flex align-items-center justify-content-center">
                                            <div class="spinner-border text-primary avatar-xxs m-auto" role="status">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                        </div>
                                        <!-- </div> -->
                                    </label>
                                </div>
                                <h5 class="fs-13 text-center mt-2">Enable</h5>
                            </div>
                            <div class="col-4">
                                <div class="form-check sidebar-setting card-radio">
                                    <input class="form-check-input" type="radio" name="data-preloader"
                                        id="preloader-view-none" value="disable">
                                    <label class="form-check-label p-0 avatar-md w-100" for="preloader-view-none">
                                        <span class="d-flex gap-1 h-100">
                                            <span class="flex-shrink-0">
                                                <span class="bg-light d-flex h-100 flex-column gap-1 p-1">
                                                    <span
                                                        class="d-block p-1 px-2 bg-primary-subtle rounded mb-2"></span>
                                                    <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                    <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                    <span class="d-block p-1 px-2 pb-0 bg-primary-subtle"></span>
                                                </span>
                                            </span>
                                            <span class="flex-grow-1">
                                                <span class="d-flex h-100 flex-column">
                                                    <span class="bg-light d-block p-1"></span>
                                                    <span class="bg-light d-block p-1 mt-auto"></span>
                                                </span>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                                <h5 class="fs-13 text-center mt-2">Disable</h5>
                            </div>
                        </div>

                    </div><!-- end preloader-menu -->
                </div>
            </div>

        </div>
        <div class="offcanvas-footer border-top p-3 text-center">
            <div class="row">
                <div class="col-6">
                    <button type="button" class="btn btn-light w-100" id="reset-layout">Reset</button>
                </div>
                <div class="col-6">
                    <a href="#!" target="_blank" class="btn btn-primary w-100">Buy Now</a>
                </div>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT -->
    <script src="cgu_dashboard/assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="cgu_dashboard/assets/libs/simplebar/simplebar.min.js"></script>
    <script src="cgu_dashboard/assets/js/pages/plugins/lord-icon-2.1.0.js"></script>
    <script src="cgu_dashboard/assets/js/plugins.js"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

    <!--datatable js-->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>

    <script src="cgu_dashboard/assets/js/pages/datatables.init.js"></script>
    <!-- App js -->
    <script src="cgu_dashboard/assets/js/app.js"></script>
    <script src="assets/js/ssweetalerts.init.js"></script>
    <script src="assets/js/sweetalert2.js"></script>



</body>

</html>