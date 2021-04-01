<?php
include "cel-plugins/library/config/functions.php";
include "cel-plugins/library/config/properties.php";

checkmaintain($link);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<title><?php echo "$pageTitle" ?></title>
<?php include "cel-plugins/library/includes/header.php" ?>


</head>
<body class="app bg-white">

<div class="container mb-5">
    <div class="row">
        <div class="app-content pt-3 p-md-3 p-lg-4">
            <div class="container-xl">

                <div class="row g-4 settings-section d-flex justify-content-center mt-4 align-items-center">
                    <div class="col-12 col-md-12 ">

                                 <div class="app-auth-branding mb-4"><img
                                class="logo-icon mr-2" src="<?php echo $favicon1; ?>" alt="logo" style="width: 70px;"></div>
                               <div class="display-5 py-2">IRP IS UNDER MAINTENACE</div>
                                <p class="cel-primary">We apologise for the inconvenience. Please check back later. </p>

                    </div>
                </div><!--//row-->

            </div><!--//container-fluid-->
        </div><!--//app-content-->
    </div><!--//row-->
</div><!--//container-->




</body>
</html>

