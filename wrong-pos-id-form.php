<?php
include "cel-plugins/library/config/database.php";
include "cel-plugins/library/config/functions.php";
include "cel-plugins/library/config/properties.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $pageTitle; ?></title>
<?php include "cel-plugins/library/includes/header.php"; ?>
</head>
<body>
<section class="cel-wrapper">

    <div class="container cel-area">
        <div class="card cel-card shadow">
            <div class="card-header">
                <div class="card-title">
                    <h2 class="text-center py-2"><?php echo $breadcrumb ?></h2>
                </div>
            </div>

            <div class="card-body py-lg-5 px-lg-4 cel-fm-body">
                <form method="post">
                    <div class="row">
                        <div class="col-md-6 py-2">
                            <div class="form-floating mb-3">
                                <input type="email" class="form-control" id="floatingInput"
                                       placeholder="name@example.com">
                                <label for="floatingInput">Email address</label>
                            </div>
                        </div>
                        <div class="col-md-6 py-2">
                            <div class="form-floating">
                                <input type="password" class="form-control" id="floatingPassword"
                                       placeholder="Password">
                                <label for="floatingPassword">Password</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 py-2">
                            <div class="form-floating mb-3">
                                <input type="email" class="form-control" placeholder="name@example.com">
                                <label for="floatingInput">Email address</label>
                            </div>
                        </div>
                        <div class="col-md-6 py-2">
                            <div class="form-floating">
                                <input type="password" class="form-control" placeholder="Password">
                                <label for="floatingPassword">Password</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-8 py-2">
                            <div class="form-floating mb-3">
                                <input type="email" class="form-control" placeholder="name@example.com">
                                <label for="floatingInput">Email address</label>
                            </div>
                        </div>
                        <div class="col-md-4 py-2">
                            <div class="form-floating">
                                <input type="date" class="form-control" placeholder="Password">
                                <label for="floatingPassword">Password</label>
                            </div>
                        </div>
                    </div>
                    <div class="py-3 float-end">
                        <button class="btn cel-btn-primary btn-danger">Continue</button>
                    </div>
                </form>
            </div>

        </div>

    </div>
<?php include "cel-plugins/library/includes/footer.php"?>
