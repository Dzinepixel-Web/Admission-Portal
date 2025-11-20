<?php
session_start();

$emsg = "";
if (isset($_POST['cgulogin'])) {
    $username = isset($_POST['username']) ? $_POST['username'] : "";
    $password = isset($_POST['password']) ? $_POST['password'] : "";
    if ($username === 'admin' && $password === 'password') {
        $_SESSION['user_name'] = $username;
        header('Location: dashboard.php');
    } else {
        $emsg = "Invalid Username and Password";
    }

}
?>
<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="light" data-sidebar-size="lg"
    data-sidebar-image="none" data-preloader="disable">

<head>

    <meta charset="utf-8" />
    <title>Sign In | CGU </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Minimal Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="https://cgu.ac.in/wp-content/themes/cgu-child/images/favicon.png">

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

<body>


    <section
        class="auth-page-wrapper py-5 position-relative d-flex align-items-center justify-content-center min-vh-100 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 offset-4">
                <div class="card mb-0 border-0 shadow-none">
                                        <div class="card-body">
                                            <div class="text-center mt-2">
                                                <h5 class="text-primary fs-20">Welcome Back !</h5>
                                                <p class="text-muted">Sign in to continue to CGU.</p>
                                            </div>
                                            <!-- danger Alert -->
                                            <?php
                                            if (isset($emsg) && $emsg != "") { ?>
                                                <div class="alert alert-danger" role="alert">
                                                    <strong> Something is very wrong! </strong> <?php echo $emsg; ?>

                                                </div>
                                            <?php } ?>


                                            <div class="p-2 mt-5">

                                                <form method="post">
                                                    <div class="mb-3">
                                                        <label for="username" class="form-label">Username</label>
                                                        <input type="text" class="form-control" id="username"
                                                            name="username" placeholder="Enter username" required>
                                                    </div>

                                                    <div class="mb-3">

                                                        <label class="form-label" for="password-input">Password</label>
                                                        <div class="position-relative auth-pass-inputgroup mb-3">
                                                            <input type="password"
                                                                class="form-control pe-5 password-input"
                                                                placeholder="Enter password" id="password-input"
                                                                name="password" required>
                                                            <button
                                                                class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon"
                                                                type="button" id="password-addon"><i
                                                                    class="ri-eye-fill align-middle"></i></button>
                                                        </div>
                                                    </div>
                                                    <div class="mt-4">
                                                        <button class="btn btn-primary w-100" type="submit"
                                                            name="cgulogin">Sign In</button>
                                                    </div>


                                                </form>

                                            </div>
                                        </div><!-- end card body -->
                                    </div><!-- end card -->
                    
                            <!--end row-->
                        </div>
                    </div>
                </div>
                <!--end col-->
            </div>
            <!--end row-->
        </div>
        <!--end container-->
    </section>

    <!-- JAVASCRIPT -->
    <script src="cgu_dashboard/assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="cgu_dashboard/assets/libs/simplebar/simplebar.min.js"></script>
    <script src="cgu_dashboard/assets/js/pages/plugins/lord-icon-2.1.0.js"></script>
    <script src="cgu_dashboard/assets/js/plugins.js"></script>

    <script src="cgu_dashboard/assets/js/pages/password-addon.init.js"></script>
</body>

</html>