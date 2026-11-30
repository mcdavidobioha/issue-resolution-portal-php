<?php
ob_start();
include "cel-plugins/library/config/properties.php";
include "cel-plugins/library/config/database.php";
require_once "cel-plugins/library/processor/login.php";
require_once __DIR__."/cel-plugins/library/PHPMailer/mailer.php";
   require_once __DIR__."/cel-plugins/library/config/properties.php";
$loginParam->out();

$access = 'app/portal/';

if (isset($_POST['login'])) {

    $login = $loginParam->validate($_POST['eplogin']);
    $password = $_POST['password'];

    if (empty($login)) {
        $msg = '
       <script type="text/javascript">

$(document).ready(function(){

    swal.fire("Error", "Please provide your email or phone", "error");
});

</script>';
    }
    elseif (empty($password)) {
        $msg = '
       <script type="text/javascript">

$(document).ready(function(){

    swal.fire("Error", "Please provide password", "error");
});

</script>';

    }
    else {

        /** @var TYPE_NAME $link */
        $query = mysqli_query($link, "select * from irp92_users where (email ='$login' or phone = '$login') and password ='" . sha1($_POST['password']) . "'");

        $row = mysqli_fetch_array($query);

        if (!empty($row)) {
            $acclevel = $row['acc_role'];
            $fname = $row['firstname'];
            $email = $row['email'];
            //Check admin login
            if ($acclevel == 1) {
                $_SESSION['adlogin'] = $_POST['eplogin'];
                $_SESSION['id'] = $row['id'];
                $host = $_SERVER['HTTP_HOST'];
                $uip = $_SERVER['REMOTE_ADDR'];
                $status = 'success';
//Send Login Email
                /** @var TYPE_NAME $mail */
                /** @var TYPE_NAME $sitemail */
                /** @var TYPE_NAME $site */
                /** @var TYPE_NAME $siteurl */
                $loginParam->sendEmail($mail, $site, $email, $sitemail, $fname, $siteurl);

//log account access
                $log = mysqli_query($link, "insert into irp92_accountlog(uid,user,userip,login_status,user_role) values('" . $_SESSION['id'] . "','" . $_SESSION['adlogin'] . "','$uip','$status','$acclevel')");
                //Send Login Success Message
                $_SESSION['msg'] = "<script type='text/javascript'>$(document).ready(function(){ toastr.success('$welcomeMsg '+' $fname')}); </script>";
//Redirect to home page
                 $uri = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');

                if (!empty($_GET['go_to'])) {
                    $prevlocation = $_GET['go_to'];
                    header("location:$prevlocation");
                } else {
                    $uri = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
                    header("location:http://$host$uri/$access");
                }
            }
//Wallet ID users



//Check staff login
            elseif ($acclevel == 2) {

                $_SESSION['stlogin'] = $_POST['eplogin'];
                $_SESSION['id'] = $row['id'];
                $host = $_SERVER['HTTP_HOST'];
                $uip = $_SERVER['REMOTE_ADDR'];
                $status = 'success';
  //Send Login Email
                 /** @var phpmail $mail */
                /** @var TYPE_NAME $sitemail */
                /** @var TYPE_NAME $site */
                /** @var TYPE_NAME $siteurl */
                $loginParam->sendEmail($mail, $site, $email, $sitemail, $fname, $siteurl);
//log account access
                $log = mysqli_query($link, "insert into irp92_accountlog(uid,user,userip,login_status,user_role) values('" . $_SESSION['id'] . "','" . $_SESSION['stlogin'] . "','$uip','$status','$acclevel')");
                //Send Login Success Message
                /** @var TYPE_NAME $welcomeMsg */
                $_SESSION['msg'] = "<script type='text/javascript'>$(document).ready(function(){ toastr.success('$welcomeMsg '+' $fname')}); </script>";
//Redirect to home page
                if (!empty($_GET['go_to'])) {
                    $prevlocation = $_GET['go_to'];
                    header("location:$prevlocation");
                } else {
                    $uri = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
                    header("location:http://$host$uri/$access");
                }
            }
            else {
                $msg = '
       <script type="text/javascript">
$(document).ready(function(){
   swal.fire("Error", "Invalid login details. Check and try again.", "error");

});
</script>';
                $uip = $_SERVER['REMOTE_ADDR'];
                $status = 'not found';
// log error
                $log = mysqli_query($link, "insert into irp92_accountlog(user,userip,login_status) values('" . $_POST['eplogin'] . "','$uip','$status')");
            }


        }
        else {
            $msg = '
       <script type="text/javascript">
$(document).ready(function(){
   swal.fire("Error", "Details not recognized", "error");

});
</script>';
            $uip = $_SERVER['REMOTE_ADDR'];
            $status = 'not found';
// log error
            $log = mysqli_query($link, "insert into irp92_accountlog(user,userip,login_status) values('" . $_POST['eplogin'] . "','$uip','$status')");
        }
    }
}

//Password Change
if (isset($_POST['remind'])) {
    //check if input is empty
    if (empty($loginParam->validate($_POST["eplogin"]))) {
        $msg = '
       <script type="text/javascript">

$(document).ready(function(){

    swal.fire("Error", "Please provide email or phone number ", "error");
});

</script>';
    }
    else {

        $eplogin = $loginParam->validate($_POST['eplogin']);
        $rmd = mysqli_query($link, "select * from irp92_users where email = '$eplogin' ");
        $row = mysqli_fetch_array($rmd);
        $email = $row['email'];
        $fname = $row['firstname'];
        $key = $row['secret_key'];
        if (!empty($row)) {
            
            // Send Email Notification
            $loginParam->passResetEmail($mail, $site, $email, $sitemail, $fname, $siteurl, $key);
  if (
                    $mail->send()
            ) {
                $msg = '
       <script type="text/javascript">
$(document).ready(function(){
   swal.fire("Success", "Password reset link sent to"+" ' . $email . '", "success");
});
</script>';
            }
  else{
           $msg = '
       <script type="text/javascript">
$(document).ready(function(){
   swal.fire("Error", "Password reset email not sent", "error");
});
</script>';
  }

        }
        else {
            $msg = '
       <script type="text/javascript">
$(document).ready(function(){
   swal.fire("Error", "Email not found", "error");
});
</script>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo 'Login | IRP' ?></title>

    <!-- Meta -->
    <?php include "cel-plugins/library/includes/header.php" ?>

</head>

<body class="app app-login p-0">
<!--<div class="loading" id="loader">Loading</div>-->
<div class="row g-0 app-auth-wrapper">

    <div class="col-12 col-md-7 col-lg-6 auth-main-col text-center p-5">
        <span class="nav-icon d-flex justify-content-lg-start ">
            <a title="home" href="<?php echo $home ?>" class="cel-primary">
    <svg xmlns="http://www.w3.org/2000/svg" width="2em" height="2em" fill="currentColor" class="bi bi-house"
         viewBox="0 0 16 16">
  <path fill-rule="evenodd"
        d="M2 13.5V7h1v6.5a.5.5 0 0 0 .5.5h9a.5.5 0 0 0 .5-.5V7h1v6.5a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 2 13.5zm11-11V6l-2-2V2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5z"/>
  <path fill-rule="evenodd"
        d="M7.293 1.5a1 1 0 0 1 1.414 0l6.647 6.646a.5.5 0 0 1-.708.708L8 2.207 1.354 8.854a.5.5 0 1 1-.708-.708L7.293 1.5z"/>
</svg>
                </a>
     </span>
        <div class="d-flex flex-column align-content-end">
            <div class="app-auth-body mx-auto">
                <div class="app-auth-branding mb-4"><a class="app-logo" href="<?php echo $home ?>"><img
                                class="logo-icon mr-2" src="<?php echo $favicon1; ?>" alt="logo"></a></div>
                <h2 class="auth-heading text-center mb-5">IRP</h2>
                <div class="auth-form-container text-left">
                    <?php if (isset($msg)) echo $msg; ?>
                    <form class="auth-form login-form" method="post">
                        <div class="email mb-3">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="eplogin" name="eplogin"
                                       placeholder="Enter Email or Phone Number" required>
                                <label for="eplogin">Email/ Phone Number/ Wallet ID</label>
                            </div>
                        </div><!--//form-group-->
                        <div class="password mb-3">
                            <div class="form-floating">
                                <input type="password" class="form-control" id="password" name="password"
                                       placeholder="Enter Password" required>
                                <label for="password">Password</label>
                            </div>
                            <div class="extra mt-3 row justify-content-between">
                                <div class="col-6">
                                    <div class="form-check">
                                        <input class="form-check-input cel-primary" type="checkbox" value=""
                                               onclick="shwpass()">
                                        <label class="form-check-label">
                                            Show password
                                        </label>
                                    </div>
                                </div><!--//col-6-->
                                <div class="col-6">
                                    <div class="forgot-password text-right">
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Forgot
                                            password?</a>
                                    </div>
                                </div><!--//col-6-->
                            </div><!--//extra-->
                        </div><!--//form-group-->
                        <div class="text-center">
                            <button type="submit" name="login"
                                    class="btn app-btn-primary cel-bgprimary btn-block theme-btn mx-auto">Login
                            </button>
                        </div>
                    </form>

                </div><!--//auth-form-container-->

            </div><!--//auth-body-->

            <footer class="app-auth-footer">
                <div class="container text-center py-3">
                    <footer class="app-footer">
                        <div class="container text-center py-3">

                            <small class="copyright">
                                <?php include "cel-plugins/library/includes/footer.php"; ?>
                            </small>

                        </div>
                    </footer><!--//app-footer-->

                </div>
            </footer><!--//app-auth-footer-->
        </div><!--//flex-column-->
    </div><!--//auth-main-col-->
    <div class="col-12 col-md-5 col-lg-6 h-100 auth-background-col bg-mask ">
        <div class="auth-background-holder">
        </div>
        <div class="auth-background-mask"></div>
		    <div class="auth-background-overlay p-3 p-lg-5">
			    <div class="d-flex flex-column align-content-end h-100">
				    <div class="h-100"></div>
				    <div class="overlay-content p-3 p-lg-4 rounded">
					    <h5 class="mb-3 overlay-title">Now you don't have to worry anymore</h5>
					    <div>Resolving complaints just got easy. Simply login and get started</div>
				    </div>
				</div>
		    </div><!--//auth-background-overlay-->
    </div><!--//auth-background-col-->

</div><!--//row-->
<!-- Button trigger modal -->

<!-- Modal -->
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
     aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header d-block">
                <h5 class="modal-title" id="staticBackdropLabel">Reset Password</h5>
                <small>Password reset link will be sent to email, if it's registered</small>
                <button type="button" class="btn-close float-right" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="auth-form login-form" method="post">
                    <div class="email mb-3">
                        <label for="eplogin" class="form-label">Email</label>
                        <input type="text" class="form-control" id="eplogin" name="eplogin"
                               placeholder="Enter Email " required>

                    </div><!--//form-group-->

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary cel-bgprimary" name="remind">Reset</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
<script type="text/javascript" src="cel-plugins/dist/vendor/jquery/jquery-3.5.1.min.js"></script>
<script type="text/javascript" src="cel-plugins/dist/vendor/popper/popper.min.js"></script>
<!--Bootstrap-->
<script type="text/javascript" src="cel-plugins/dist/bootstrap/js/bootstrap.min.js"></script>

<script>
    function shwpass() {
        var x = document.getElementById("password");
        if (x.type === "password") {
            x.type = "text";
        } else {
            x.type = "password";
        }
    }

</script>

</body>
</html>

