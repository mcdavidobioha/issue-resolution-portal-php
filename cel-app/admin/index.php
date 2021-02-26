<?php
include "../../cel-plugins/library/config/database.php";
include "../../cel-plugins/library/config/functions.php";
include "../../cel-plugins/library/config/properties.php";
//Greeting
$hour = date('H');
if ($hour >= 16) {
    $greetings = "Good Evening";
} elseif ($hour >= 11) {
    $greetings = "Good Afternoon";
} elseif ($hour < 12) {
    $greetings = "Good Morning";
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <title><?php echo "Dashboard -  $sitename" ?></title>
	<?php include "../../cel-plugins/library/includes/app/head.php"?>
</head> 

<body class="app">
<div class="loading" id="loader">Loading</div>
   <?php include "../../cel-plugins/library/includes/app/top-nav.php"?>
    
    <div class="app-wrapper">
	    
	    <div class="app-content pt-3 p-md-3 p-lg-4">
		    <div class="container-xl">

                <div class="d-flex justify-content-between">
			    <h1 class="app-page-title"><?php echo $greetings ?> Staff</h1>
      	<div class="form-check form-switch mb-3">
										<input class="form-check-input" type="checkbox" id="settings-switch-2" onclick="darkMode()">
										<label class="form-check-label" for="settings-switch-2">Enable Darkmode</label>
									</div>

                </div>

			    <div class="row g-4 mb-4">
				    <div class="col-6 col-lg-3">

					    <div class="app-card app-card-stat shadow-sm h-100">
                             <span class="badge cel-bgprimary" style="float: right;">Create New</span>
						    <div class="app-card-body p-3 p-lg-4 pt-2">
							    <h4 class="stats-type mb-1">Total Tickets</h4>
							    <div class="stats-figure">0</div>
						    </div><!--//app-card-body-->
						    <a class="app-card-link-mask" href="<?php echo $createTicket; ?>"></a>
					    </div><!--//app-card-->
				    </div><!--//col-->

				    <div class="col-6 col-lg-3">
					    <div class="app-card app-card-stat shadow-sm h-100">
						    <div class="app-card-body p-3 p-lg-4">
							    <h4 class="stats-type mb-1">Open Tickets</h4>
							    <div class="stats-figure">0</div>
						    </div><!--//app-card-body-->
						    <a class="app-card-link-mask" href="<?php echo $openTicket; ?>"></a>
					    </div><!--//app-card-->
				    </div><!--//col-->
				    <div class="col-6 col-lg-3">
					    <div class="app-card app-card-stat shadow-sm h-100">
						    <div class="app-card-body p-3 p-lg-4">
							    <h4 class="stats-type mb-1">Processing Tickets</h4>
							    <div class="stats-figure">0</div>
						    </div><!--//app-card-body-->
						    <a class="app-card-link-mask" href="<?php echo $processingTicket; ?>"></a>
					    </div><!--//app-card-->
				    </div><!--//col-->
				    <div class="col-6 col-lg-3">
					    <div class="app-card app-card-stat shadow-sm h-100">
						    <div class="app-card-body p-3 p-lg-4">
							    <h4 class="stats-type mb-1">Resolved Tickets</h4>
							    <div class="stats-figure">0</div>
						    </div><!--//app-card-body-->
						    <a class="app-card-link-mask" href="<?php echo $resolvedTicket; ?>"></a>
					    </div><!--//app-card-->
				    </div><!--//col-->
			    </div><!--//row-->
			    <div class="row g-4 mb-4">
				    <div class="col-12 col-lg-4">
					    <div class="app-card app-card-basic d-flex flex-column align-items-start shadow-sm">
						    <div class="app-card-header p-3 border-bottom-0">
						        <div class="row align-items-center gx-3">
							        <div class="col-auto">
								        <div class="app-icon-holder">
<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" fill="currentColor" class="bi bi-tag" viewBox="0 0 16 16">
  <path d="M3 2v4.586l7 7L14.586 9l-7-7H3zM2 2a1 1 0 0 1 1-1h4.586a1 1 0 0 1 .707.293l7 7a1 1 0 0 1 0 1.414l-4.586 4.586a1 1 0 0 1-1.414 0l-7-7A1 1 0 0 1 2 6.586V2z"/>
  <path d="M5.5 5a.5.5 0 1 1 0-1 .5.5 0 0 1 0 1zm0 1a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3zM1 7.086a1 1 0 0 0 .293.707L8.75 15.25l-.043.043a1 1 0 0 1-1.414 0l-7-7A1 1 0 0 1 0 7.586V3a1 1 0 0 1 1-1v5.086z"/>
</svg>
									    </div><!--//icon-holder-->
						                
							        </div><!--//col-->
							        <div class="col-auto">
								        <h4 class="app-card-title">Quick Ticket</h4>
							        </div><!--//col-->
						        </div><!--//row-->
						    </div><!--//app-card-header-->
						    <div class="app-card-body px-4">
							    
							    <div class="intro">Create a quick ticket incase it's urgent</div>
						    </div><!--//app-card-body-->
						    <div class="app-card-footer p-4 mt-auto">
							   <a class="btn app-btn-secondary" href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Create New</a>
						    </div><!--//app-card-footer-->
						</div><!--//app-card-->
				    </div><!--//col-->
				    <div class="col-12 col-lg-6 d-none">
					    <div class="app-card app-card-basic d-flex flex-column flex-fill align-items-start shadow-sm">
						    <div class="app-card-header p-3 border-bottom-0">
						        <div class="row align-items-center gx-3">
							        <div class="col-auto">
								        <div class="app-icon-holder">
		<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" fill="currentColor" class="bi bi-file-text" viewBox="0 0 16 16">
  <path d="M5 4a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1H5zm-.5 2.5A.5.5 0 0 1 5 6h6a.5.5 0 0 1 0 1H5a.5.5 0 0 1-.5-.5zM5 8a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1H5zm0 2a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1H5z"/>
  <path d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2zm10-1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1z"/>
</svg>
									    </div><!--//icon-holder-->
						                
							        </div><!--//col-->
							        <div class="col-auto">
								        <h4 class="app-card-title">Quick Draft</h4>
							        </div><!--//col-->
						        </div><!--//row-->
						    </div><!--//app-card-header-->
						    <div class="app-card-body px-4">
							    
							     <form class="">
        <div class="form-floating mb-3">
  <input type="email" class="form-control form-control-sm" id="floatingInput" placeholder="name@example.com">
  <label for="floatingInput">Title</label>
</div>

                                     <div class="form-floating">
  <textarea class="form-control mb-3" placeholder="Leave a comment here" id="floatingTextarea2" ></textarea>
  <label for="floatingTextarea2">Comments</label>
</div>
                                       <a class="btn cel-btnprimary mb-3" href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Create New</a>
							    </form>
						    </div><!--//app-card-body-->

						</div><!--//app-card-->
				    </div><!--//col-->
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
