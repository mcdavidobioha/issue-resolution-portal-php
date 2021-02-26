<?php
include "../../cel-plugins/library/config/database.php";
include "../../cel-plugins/library/config/functions.php";
include "../../cel-plugins/library/config/properties.php";
?>
<!DOCTYPE html>
<html lang="en"> 
<head>
    <title><?php echo $pageTitle ?></title>
    
    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php include "../../cel-plugins/library/includes/app/head.php"?>

</head> 

<body class="app app-login p-0">
<div class="loading" id="loader">Loading</div>
    <div class="row g-0 app-auth-wrapper">
	    <div class="col-12 col-md-7 col-lg-6 auth-main-col text-center p-5">
		    <div class="d-flex flex-column align-content-end">
			    <div class="app-auth-body mx-auto">	
				    <div class="app-auth-branding mb-4"><a class="app-logo" href="index.php"><img class="logo-icon mr-2" src="<?php echo $favicon2; ?>" alt="logo"></a></div>
					<h2 class="auth-heading text-center mb-5">IRP</h2>
			        <div class="auth-form-container text-left">
						<form class="auth-form login-form">         
							<div class="email mb-3">
								<label class="sr-only" for="signin-email">Email</label>
								<input id="signin-email" name="signin-email" type="email" class="form-control signin-email" placeholder="Email address" required="required">
							</div><!--//form-group-->
							<div class="password mb-3">
								<label class="sr-only" for="signin-password">Password</label>
								<input id="signin-password" name="signin-password" type="password" class="form-control signin-password" placeholder="Password" required="required">
								<div class="extra mt-3 row justify-content-between">
									<div class="col-6">
										<div class="form-check">
											<input class="form-check-input cel-primary" type="checkbox" value="" onclick="shwpass()">
											<label class="form-check-label">
											Show password
											</label>
										</div>
									</div><!--//col-6-->
									<div class="col-6">
										<div class="forgot-password text-right">
											<a href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Forgot password?</a>
										</div>
									</div><!--//col-6-->
								</div><!--//extra-->
							</div><!--//form-group-->
							<div class="text-center">
								<button type="submit" class="btn app-btn-primary cel-bgprimary btn-block theme-btn mx-auto" onclick="login()">Login</button>
							</div>
						</form>

					</div><!--//auth-form-container-->	

			    </div><!--//auth-body-->

			    <footer class="app-auth-footer">
				    <div class="container text-center py-3">
				         <!--/* This template is free as long as you keep the footer attribution link. If you'd like to use the template without the attribution link, you can buy the commercial license via our website: themes.3rdwavemedia.com Thank you for your support. :) */-->
			        <small class="copyright"><?php include "../../cel-plugins/library/includes/footer.php"?></small>

				    </div>
			    </footer><!--//app-auth-footer-->
		    </div><!--//flex-column-->   
	    </div><!--//auth-main-col-->
	    <div class="col-12 col-md-5 col-lg-6 h-100 auth-background-col ">
		    <div class="auth-background-holder">
		    </div>
		    <div class="auth-background-mask"></div>
	    </div><!--//auth-background-col-->
    
    </div><!--//row-->
    <!-- Button trigger modal -->

<!-- Modal -->
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Modal title</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        ...
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Understood</button>
      </div>
    </div>
  </div>
</div>
        <!-- Javascript -->
        <script type="text/javascript" src="../../cel-plugins/dist/vendor/jquery/jquery-3.5.1.min.js"></script>
    <script src="../../cel-plugins/dist/vendor/popper/popper.min.js"></script>
    <script src="../../cel-plugins/dist/js/custom.js"></script>
    <script src="../../cel-plugins/dist/bootstrap/js/bootstrap.min.js"></script>
<script>
    function shwpass() {
  var x = document.getElementById("signin-password");
  if (x.type === "password") {
    x.type = "text";
  } else {
    x.type = "password";
  }
}
//login
    function login(){
        window.location.href = "index.php";
    }
</script>

</body>
</html> 

