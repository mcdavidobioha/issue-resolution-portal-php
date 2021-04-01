<?php
include "../../cel-plugins/library/config/functions.php";
include "../../cel-plugins/library/config/properties.php";
checkstlogin();
maintain($link);

if (isset($_POST['debug'])) {

  $checkbox = $_POST['mtmode'];

    $chkdouble = mysqli_query($link, "update irp92_settings set maintenance= '$checkbox' ");


        if ($chkdouble == 1 && $checkbox == 1) {
            $msg = "<script type='text/javascript'>
var login = 'cel-app/dashboard/login.php.backup.backup'
$(document).ready(function() {
 Swal.fire({
  icon: 'success',
  title: 'Success',
  text: 'Maintenance Mode enabled'

})
})
</script>";
        }
        elseif ($checkbox = 0) {
                     $msg = "<script type='text/javascript'>
var login = 'cel-app/dashboard/login.php.backup.backup'
$(document).ready(function() {
 Swal.fire({
  icon: 'success',
  title: 'Success',
  text: 'Maintenance Mode disabled'

})
})
</script>";
        }
        else {
            $msg = '<script type="text/javascript">
$(document).ready(function() {
  swal.fire({
      title: "Error",
     text: "Failure enabling maintenance mode! Try again.",
     icon: "error"
  
      
  })
//toastr.error("Failure changing password, try again.")
})
</script>';
        }

}
?>
<!DOCTYPE html>
<html lang="en"> 
<head>
    <title><?php echo $pageTitle ?></title>
	<?php include "../../cel-plugins/library/includes/app/head.php"?>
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

   <?php include "../../cel-plugins/library/includes/app/top-nav.php"?>
 <div class="loading" id="loader">Loading</div>
     <div class="app-wrapper">

	    <div class="app-content pt-3 p-md-3 p-lg-4">
		    <div class="container-xl">
				    <h1 class="app-page-title"><?php echo $breadcrumb; ?></h1>
		    <hr class="mb-4">
 <?php
                                    if (isset($msg)) echo $msg;
                                    ?>
                <div class="row g-4 settings-section">
	                <div class="col-12 col-md-4">
		                <h3 class="section-title">General</h3>
                        <div class="section-intro">IRP general settings section</div>
	                </div>
	                <div class="col-12 col-md-8">
		                <div class="app-card app-card-settings shadow-sm p-4">
                            <?php
                            $query = mysqli_query($link, "select * from irp92_settings");
                            $record = $query->fetch_assoc();
                            ?>
						    <div class="app-card-body">
							    <form class="settings-form" method="post">
								    <div class="mb-3">
									    <label for="setting-input-1" class="form-label">IRP Name</label>
									    <input type="text" class="form-control" name id="setting-input-1" value="<?php echo $record['sitename'] ?>" >
									</div>
								    <div class="mb-3">
									    <label for="setting-input-3" class="form-label">IRP Email Address</label>
									    <input type="email" class="form-control" id="setting-input-3" value="<?php echo $record['site_email'] ?>">
									</div>
									<button type="submit" class="btn app-btn-primary cel-bgprimary" >Save Changes</button>
							    </form>
						    </div><!--//app-card-body-->

						</div><!--//app-card-->
	                </div>
                </div><!--//row-->
                <hr class="my-4">
                <div class="row g-4 settings-section">
	                <div class="col-12 col-md-4">
		                <h3 class="section-title">Debug & Maintenance (Advanced)</h3>
		                <div class="section-intro">Use this if you know what you're doing. </div>
	                </div>
	                <div class="col-12 col-md-8">
		                <div class="app-card app-card-settings shadow-sm p-4">
						    <div class="app-card-body">
							    <form class="settings-form" method="post">
						 <div class="form-check mb-3">
                             <?php
                             $maint = mysqli_query($link, "select * from irp92_settings");

$rows = $maint->fetch_assoc();
$mt=$rows['maintenance'];
                             ?>      <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input check" type="radio" name="mtmode"
                                           id="setpassword"  value="1"
                                    <?php if ($mt ==1) echo 'checked'?>
                                    >

                                    <label class="form-check-label" for="setpassword">
                                      <?php if ($mt ==1) echo '<span class="badge cel-bgprimary">Active</span>'?>
                                      Enable Maintenance Mode
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input check" type="radio" id="setpassword" value="0" <?php if ($mt ==0) echo 'checked'?> name="mtmode">
                                    <label class="form-check-label" for="setpassword">
                                    Disable Maintenance Mode
                                    </label>
                                </div>
                            </div>
                        </div>
									<div class="mt-3">
									    <button type="submit" name="debug" class="btn app-btn-primary cel-bgprimary" >Save Changes</button>
									</div>
							    </form>
						    </div><!--//app-card-body-->
						</div><!--//app-card-->
	                </div>
                </div><!--//row-->

			    <hr class="my-4">
		    </div><!--//container-fluid-->
	    </div><!--//app-content-->


    </div><!--//app-wrapper-->

 
<?php include "../../cel-plugins/library/includes/app/footer.php"?>
