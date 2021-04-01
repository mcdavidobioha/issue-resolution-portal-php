<?php
include "cel-plugins/library/config/functions.php";
include "cel-plugins/library/config/properties.php";


maintain($link);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo $tagline .' | '. $sitename?></title>
<?php include "cel-plugins/library/includes/header.php" ?>

</head>
<body class="app">
<?php include "cel-plugins/library/includes/app/htop-nav.php" ?>
<div class="container mb-5">
    <div class="row">
        <div class="app-content pt-3 p-md-3 p-lg-4">
            <div class="container-xl">

                <?php
                if (isset($msg)) echo $msg;
                if (isset($_SESSION['msg'])) echo $_SESSION['msg'];
                unset($_SESSION['msg']);
                ?>
                <div class="row g-4 settings-section d-flex justify-content-center mt-5">
                    <div class="col-12 col-md-8 ">
                        <div class="app-card app-card-settings shadow-sm p-4">

                            <div class="app-card-body py-4">
                             <div class="row d-flex text-center text-capitalize">
                                 <?php
                                 $status = 1;
                                 $query = mysqli_query($link, "select * from irp92_forms where status ='$status'");

                                 foreach ($query as $rows):
                                 ?>
                   <div class="col-md-6 py-3">
                       <a href="<?php echo $rows['url']; ?>" class="btn cel-primary"><?php echo $rows['form_name']?><i class="bi-arrow-right"></i></a>
                   </div>
                                 <?php endforeach; ?>
               </div>
                            </div><!--//app-card-body-->

                        </div><!--//app-card-->
                    </div>
                </div><!--//row-->

            </div><!--//container-fluid-->
        </div><!--//app-content-->
    </div><!--//row-->
</div><!--//container-->

<?php include "cel-plugins/library/includes/app/hbottom-nav.php" ?>
<footer class="app-footer">
    <div class="container text-center py-3">

        <small class="copyright"> <?php include "cel-plugins/library/includes/app/footer.php"; ?></small>

    </div>
</footer><!--//app-footer-->

<!-- Javascript -->
<script type="text/javascript" src="cel-plugins/dist/vendor/jquery/jquery-3.5.1.min.js"></script>
<script src="cel-plugins/dist/vendor/popper/popper.min.js"></script>
<script src="cel-plugins/dist/bootstrap/js/bootstrap.min.js"></script>
<!-- Page Specific JS -->
<script src="cel-plugins/dist/cel-app/js/app.js"></script>
<script>

</script>
</body>
</html> 

