<?php
include "cel-plugins/library/config/functions.php";
include "cel-plugins/library/config/properties.php";
require_once "cel-plugins/library/processor/login.php";

maintain($link);

if(isset($_REQUEST['email']) && !empty($_REQUEST['email']) AND isset($_REQUEST['secret_key']) && !empty($_REQUEST['secret_key'])){
    // Verify data
    $email = mysqli_real_escape_string($link, $loginParam->validate($_GET['email'])); // Set email variable
    $hash = mysqli_real_escape_string($link,$loginParam->validate($_GET['secret_key'])); // Set hash variable

    $search = mysqli_query($link, "SELECT email, secret_key FROM irp92_users WHERE email='" .$email."' AND secret_key='".$hash."' ");

}
else{

       header("location:404.php");
}

if (isset($_POST['submit'])) {

    $password = $_POST['password']; // Set email variable
    $passhash = sha1($password);

    $query = mysqli_query($link, "update irp92_users set password ='$passhash' where email='$email'");


    if ($query) {
        $msg = "<script type='text/javascript'>
var login = 'cel-app/homelogin.php.backup'
$(document).ready(function() {
 Swal.fire({
  icon: 'success',
  title: 'Success',
  text: 'Password reset successful',
  footer: '<a href=\"login.php\" class=\"cel-primary\">Login</a>'
})
})
</script>";
        $redirect = 'Redirecting to login page <img src="cel-plugins/dist/img/spinner.gif" style="background: transparent; width: 50px; height: auto;" class="img-fluid" alt="loader">';
        header("refresh:5;url=login.php");
    }else{
                 $msg = '<script type="text/javascript">
$(document).ready(function() {
  swal.fire({
      title: "Error",
     text: "Password reset failed, try again.",
     icon: "error"
      
  })
})
</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<title><?php echo "$pageTitle" ?></title>
<?php include "cel-plugins/library/includes/header.php" ?>
    <script type="text/javascript">
function valid()
{
 if(document.reset.password.value!== document.reset.confirmpassword.value)
{
swal.fire("Error", "Password mismatch, please check and try again.","error");
document.reset.confirmpassword.focus();
return false;
}
return true;
}
</script>
</head>
<body class="app">

<div class="container mb-5">
    <div class="row">
        <div class="app-content pt-3 p-md-3 p-lg-4">
            <div class="container-xl">

                <h1 class="app-page-title"><?php echo $breadcrumb.'';
                if (isset($redirect)) echo ' - '.$redirect;
                ?></h1>
                <hr class="mb-4">

                <?php
                if (isset($msg)) echo $msg;
                ?>
                <div class="row g-4 settings-section d-flex justify-content-center">
                    <div class="col-12 col-md-8 ">
                        <div class="app-card app-card-settings shadow-sm p-4">

                            <div class="app-card-body py-4">
                                <form class="settings-form" method="post" name="reset" id="reset">
                                    <div class="row d-flex justify-content-center">
                                        <div class="col-md-10 mb-3">
                                            <label for="password" class="form-label">New Password</label>
                                            <input type="password" class="form-control form-control-sm" name="password"
                                                   id="password"
                                                   placeholder="" required>
                                        </div>
                                        <div class="col-md-10 mb-3">
                                            <label for="confirmpassword" class="form-label">Confirm New Password</label>
                                            <input type="password" class="form-control form-control-sm" name="confirmpassword"
                                                   id="confirmpassword" placeholder="" required>
                                        </div>
                                    </div>


                                    <div class="d-flex justify-content-end py-3">
                                        <button type="submit"
                                                class="btn app-btn-primary cel-bgprimary" name="submit" onclick="return valid();">Continue
                                        </button>
                                    </div>
                                </form>
                            </div><!--//app-card-body-->

                        </div><!--//app-card-->
                    </div>
                </div><!--//row-->

            </div><!--//container-fluid-->
        </div><!--//app-content-->
    </div><!--//row-->
</div><!--//container-->


<footer class="app-footer">
    <div class="container text-center py-3">

        <small class="copyright"> <?php include "cel-plugins/library/includes/app/footer.php"; ?></small>

    </div>
</footer><!--//app-footer-->


</body>
</html> 

