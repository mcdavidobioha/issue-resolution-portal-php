<?php
include "../../cel-plugins/library/config/functions.php";
include "../../cel-plugins/library/config/properties.php";
checkstlogin();
maintain($link);
if (isset($_POST['save'])){
    $path = "../../cel-plugins/dist/cel-app/images/users/";
    $id = $_SESSION['stlogin'];

    $img = $path.$_FILES['avatar']['name'];

    move_uploaded_file($_FILES["avatar"]["tmp_name"],$img);

    $query = mysqli_query($link, "update irp92_users set avatar ='$img' where (email ='$id' or phone = '$id')");
    var_dump($query);

    if ($query){

      $msg = '<script type="text/javascript">
$(document).ready(function() {
//  swal.fire({
//      title: "Success",
//     text: "Ticket created successfully",
//     icon: "success",
//     showConfirmButton: false
//      
//  })
toastr.success("Avatar changed successfully")
})
</script>';
          }

else {
     $msg = '<script type="text/javascript">
$(document).ready(function() {
//  swal.fire({
//      title: "Error",
//     text: "Ticket creation failed! Try again.",
//     icon: "error",
//     showConfirmButton: false
//      
//  })
toastr.error("Failure changing avatar, try again.")
})
</script>';
}
}
if (isset($_POST['submit'])) {
$id = $_SESSION['id'];
    $password = $_POST['password'];
    $passhash = sha1($password);
    $chkdouble = mysqli_query($link, "select * from irp92_users where id ='$id'");

    $passcheck = mysqli_fetch_array($chkdouble);

    $passarray = $passcheck['password'];

    if ($_POST['password'] == sha1($passarray)) {
        $msg = "<script type='text/javascript'>
$(document).ready(function() {
 Swal.fire({
  icon: 'error',
  title: 'Error',
  text: 'Old password must not be used again, kindly try a new password'

})
})
</script>";
    } else {

        $query = mysqli_query($link, "update irp92_users set password ='$passhash' where id = '$id'");


        if ($query) {
            $msg = "<script type='text/javascript'>
var login = 'cel-app/dashboard/login.php.backup.backup'
$(document).ready(function() {
 Swal.fire({
  icon: 'success',
  title: 'Success',
  text: 'Password change successful'

})
})
</script>";
        } else {
            $msg = '<script type="text/javascript">
$(document).ready(function() {
  swal.fire({
      title: "Error",
     text: "Password change failed! Try again.",
     icon: "error"
  
      
  })
//toastr.error("Failure changing password, try again.")
})
</script>';
        }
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
			   <div class="row gy-4">
	                <div class="col-12 col-lg-6">
		                <div class="app-card app-card-account shadow-sm d-flex flex-column align-items-start">
						    <div class="app-card-header p-3 border-bottom-0">
						        <div class="row align-items-center gx-3">
							        <div class="col-auto">
								        <div class="app-icon-holder">
										    <svg width="1em" height="1em" viewBox="0 0 16 16" class="bi bi-person" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
  <path fill-rule="evenodd" d="M10 5a2 2 0 1 1-4 0 2 2 0 0 1 4 0zM8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm6 5c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z"/>
</svg>
									    </div><!--//icon-holder-->

							        </div><!--//col-->
							        <div class="col-auto">
								        <h4 class="app-card-title">Profile</h4>
							        </div><!--//col-->
						        </div><!--//row-->
						    </div><!--//app-card-header-->
						    <div class="app-card-body px-4 w-100">
                                <?php
                                $query = mysqli_query($link, "select irp92_users.*, irp92_department.dept_name from irp92_users left join irp92_department on irp92_users.department_id = irp92_department.id where irp92_users.id='" .$_SESSION['id']."'");
                                $row = $query->fetch_assoc();
                                ?>
							    <div class="item border-bottom py-3">
								    <div class="row justify-content-between align-items-center">
									    <div class="col-auto">
										    <div class="item-label mb-2"><strong>Photo</strong></div>
                                            <?php
                                            $img = $row['avatar'];
                                            if ($img == ""){
                                            ?>
										    <div class="item-data"><img class="profile-image rounded-circle " src="<?php echo $avatar?>" alt=""></div>
                                            <?php } else { ?>
										    <div class="item-data"><img class="profile-image rounded-circle" src="<?php echo $img?>" alt=""></div>
                                            <?php } ?>
									    </div><!--//col-->
									    <div class="col text-right">
										    <a class="btn-sm app-btn-secondary" href="#" data-bs-toggle="modal" data-bs-target="#changedp">Change</a>
									    </div><!--//col-->
								    </div><!--//row-->
							    </div><!--//item-->
							    <div class="item border-bottom py-3">
								    <div class="row justify-content-between align-items-center">
									    <div class="col-auto">
										    <div class="item-label"><strong>Name</strong></div>
                                            <?php
                                            $name = $row ['firstname'].' '.$row['lastname'];
                                            ?>
									        <div class="item-data"><?php echo $name ?></div>
									    </div><!--//col-->
									    <div class="col text-right">
										    <a class="btn-sm app-btn-secondary d-none" href="#">Change</a>
									    </div><!--//col-->
								    </div><!--//row-->
							    </div><!--//item-->
							    <div class="item border-bottom py-3">
								    <div class="row justify-content-between align-items-center">
									    <div class="col-auto">
										    <div class="item-label"><strong>Email</strong></div>
                                             <?php
                                            $email = $row ['email'];
                                            ?>
									        <div class="item-data"><?php echo $email ?></div>
									    </div><!--//col-->
									    <div class="col text-right">
										    <a class="btn-sm app-btn-secondary d-none" href="#">Change</a>
									    </div><!--//col-->
								    </div><!--//row-->
							    </div><!--//item-->
							    <div class="item border-bottom py-3">
								    <div class="row justify-content-between align-items-center">
									    <div class="col-auto">
										    <div class="item-label"><strong>Phone</strong></div>
                                             <?php
                                            $phone = $row ['phone'];
                                            ?>
									        <div class="item-data"><?php echo $phone ?></div>
									    </div><!--//col-->
									    <div class="col text-right">
										    <a class="btn-sm app-btn-secondary d-none" href="#">Change</a>
									    </div><!--//col-->
								    </div><!--//row-->
							    </div><!--//item-->
							    <div class="item border-bottom py-3">
								    <div class="row justify-content-between align-items-center">
									    <div class="col-auto">
										    <div class="item-label"><strong>Department</strong></div>
                                             <?php
                                            $dept = $row ['dept_name'];
                                            ?>
									        <div class="item-data">
										      <?php echo $dept ?>
									        </div>
									    </div><!--//col-->
									    <div class="col text-right">
										    <a class="btn-sm app-btn-secondary d-none" href="#">Change</a>
									    </div><!--//col-->
								    </div><!--//row-->
							    </div><!--//item-->
						    </div><!--//app-card-body-->
						</div><!--//app-card-->
	                </div><!--//col-->
	                <div class="col-12 col-lg-6">
		                <div class="app-card  shadow-sm d-flex flex-column align-items-start">
						    <div class="app-card-header p-3 border-bottom-0">
						        <div class="row align-items-center gx-3">
							        <div class="col-auto">
								        <div class="app-icon-holder">
										    <svg width="1em" height="1em" viewBox="0 0 16 16" class="bi bi-shield-check" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
  <path fill-rule="evenodd" d="M5.443 1.991a60.17 60.17 0 0 0-2.725.802.454.454 0 0 0-.315.366C1.87 7.056 3.1 9.9 4.567 11.773c.736.94 1.533 1.636 2.197 2.093.333.228.626.394.857.5.116.053.21.089.282.11A.73.73 0 0 0 8 14.5c.007-.001.038-.005.097-.023.072-.022.166-.058.282-.111.23-.106.525-.272.857-.5a10.197 10.197 0 0 0 2.197-2.093C12.9 9.9 14.13 7.056 13.597 3.159a.454.454 0 0 0-.315-.366c-.626-.2-1.682-.526-2.725-.802C9.491 1.71 8.51 1.5 8 1.5c-.51 0-1.49.21-2.557.491zm-.256-.966C6.23.749 7.337.5 8 .5c.662 0 1.77.249 2.813.525a61.09 61.09 0 0 1 2.772.815c.528.168.926.623 1.003 1.184.573 4.197-.756 7.307-2.367 9.365a11.191 11.191 0 0 1-2.418 2.3 6.942 6.942 0 0 1-1.007.586c-.27.124-.558.225-.796.225s-.526-.101-.796-.225a6.908 6.908 0 0 1-1.007-.586 11.192 11.192 0 0 1-2.417-2.3C2.167 10.331.839 7.221 1.412 3.024A1.454 1.454 0 0 1 2.415 1.84a61.11 61.11 0 0 1 2.772-.815z"/>
  <path fill-rule="evenodd" d="M10.854 6.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 8.793l2.646-2.647a.5.5 0 0 1 .708 0z"/>
</svg>
									    </div><!--//icon-holder-->

							        </div><!--//col-->
							        <div class="col-auto">
								        <h4 class="app-card-title">Security</h4>
							        </div><!--//col-->
						        </div><!--//row-->
						    </div><!--//app-card-header-->
						    <div class="app-card-body px-4 w-100">

							    <div class="item border-bottom py-3">
								    <div class="row justify-content-between align-items-center">
									    <div class="col-auto">
										    <div class="item-label"><strong>Password</strong></div>
									        <div class="item-data">••••••••</div>
									    </div><!--//col-->
									    <div class="col text-right">
										    <a class="btn-sm app-btn-secondary" href="#" data-bs-toggle="modal" data-bs-target="#changepass">Change</a>
									    </div><!--//col-->
								    </div><!--//row-->
							    </div><!--//item-->
							    <div class="item border-bottom py-3">
								    <div class="row justify-content-between align-items-center">
									    <div class="col-auto">
										    <div class="item-label"><strong>Two-Factor Authentication</strong></div>
									        <div class="item-data d-none">You haven't set up two-factor authentication. </div>
									        <div class="item-data">Coming soon.. </div>
									    </div><!--//col-->
									    <div class="col text-right">
										    <a class="btn-sm app-btn-secondary d-none" href="#">Set up</a>
									    </div><!--//col-->
								    </div><!--//row-->
							    </div><!--//item-->
						    </div><!--//app-card-body-->


						</div><!--//app-card-->
	                </div>
                </div><!--//row-->
			    
		    </div><!--//container-fluid-->
	    </div><!--//app-content-->
<!--create ticket-->


<!--Change avatar Modal -->
<div class="modal fade" id="changedp" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="ChangeDisplayPicture" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="ChangeDisplayPicture">Change Profile Avatar</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body py-3 px-3 border-bottom-0">
 <form method="post" enctype="multipart/form-data">
          <div class="form-group">

                                            <div class="avatar-upload">
                                                <div class="avatar-edit">
                                                    <input type='file' id="imageUpload" name="avatar" accept=".png, .jpg, .jpeg"/>
                                                    <label for="imageUpload"></label>
                                                </div>
                                                <div class="avatar-preview">
                                                      <?php
                            $query = mysqli_query($link, "select * from irp92_users where id = '" .$_SESSION['id']."'");
                            $rows = $query->fetch_assoc();
                            if ($rows['avatar'] == " "){
                            ?>
                             <div id="imagePreview" style="background-image: url(<?php echo $avatar; ?>);">
                            <?php }
                            else {
                            ?>
                                <div id="imagePreview" style="background-image: url(<?php echo $rows['avatar'] ?>);">

                            <?php } ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
   <div class="modal-footer">
        <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Close</button>
        <button type="submit" name="save" class="btn cel-btn-primary">Save</button>
      </div>
   </form>
      </div>


    </div>
  </div>
</div>
<!--change password modal-->
        <div class="modal fade" id="changepass" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="ChangeDisplayPicture" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="ChangeDisplayPicture">Change Password</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body py-3 px-3 border-bottom-0">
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
      </div>


    </div>
  </div>
</div>
<?php include "../../cel-plugins/library/includes/app/footer.php"?>
