<?php
include "../../cel-plugins/library/config/database.php";
include "../../cel-plugins/library/config/functions.php";
include "../../cel-plugins/library/config/properties.php";

?>
<!DOCTYPE html>
<html lang="en"> 
<head>
    <title><?php echo "$pageTitle -  $sitename" ?></title>
	<?php include "../../cel-plugins/library/includes/app/head.php"?>
</head> 

<body class="app">

   <?php include "../../cel-plugins/library/includes/app/top-nav.php"?>
 <div class="loading" id="loader">Loading</div>
    <div class="app-wrapper">
	    
	    <div class="app-content pt-3 p-md-3 p-lg-4">
		    <div class="container-xl">
			    
			    <h1 class="app-page-title"><?php echo $breadcrumb; ?></h1>
		    <hr class="mb-4">

			    <div class="row g-4 mb-4 d-flex justify-content-center">
				    <div class="col-6 col-lg-3">

				    </div><!--//col-->
			    </div><!--//row-->

                <div class="row g-4 settings-section">
                    <div class="col-12 col-md-8">
		                <div class="app-card app-card-settings shadow-sm p-4">

						    <div class="app-card-body">
							    <form class="settings-form">
								    <div class="form-floating mb-3">
  <input type="email" class="form-control form-control-sm" id="floatingInput" placeholder="name@example.com">
  <label for="floatingInput">Title</label>
</div>
									<div class="mb-3">
									    <label for="setting-input-2" class="form-label">Contact Name</label>
									    <input type="text" class="form-control" id="setting-input-2" value="Steve Doe" required>
									</div>
								    <div class="mb-3">
									    <label for="setting-input-3" class="form-label">Business Email Address</label>
									    <input type="email" class="form-control" id="setting-input-3" value="hello@companywebsite.com">
									</div>
									<button type="submit" class="btn app-btn-primary cel-bgprimary" >Continue</button>
							    </form>
						    </div><!--//app-card-body-->

						</div><!--//app-card-->
	                </div>
	                <div class="col-12 col-md-4">
		                  <div class="app-card app-card-stat shadow-sm">
						    <div class="app-card-body p-3 p-lg-4">
							    <h4 class="stats-type mb-1">Total Tickets</h4>
							    <div class="stats-figure">0</div>
						    </div><!--//app-card-body-->
						    <a class="app-card-link-mask" href="#"></a>
					    </div><!--//app-card-->
	                </div>
                </div><!--//row-->
			    
		    </div><!--//container-fluid-->
	    </div><!--//app-content-->
<!--create ticket-->


<!--Quick Ticket Modal -->
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Modal title</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        ...
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn cel-btn-primary">Save</button>
      </div>
    </div>
  </div>
</div>
<?php include "../../cel-plugins/library/includes/app/footer.php"?>
