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

			   <div class="row gy-4">
	                <div class="col-12 col-lg-12">
		                <div class="app-card app-card-account shadow-sm d-flex flex-column align-items-start">

						    <div class="app-card-header p-3 border-bottom-0">
						        <div class="row align-items-baseline justify-content-between gx-3">
							        <div class="col-auto">
								        <div class="app-icon-holder">
								<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" fill="currentColor" class="bi bi-tags" viewBox="0 0 16 16">
  <path d="M3 2v4.586l7 7L14.586 9l-7-7H3zM2 2a1 1 0 0 1 1-1h4.586a1 1 0 0 1 .707.293l7 7a1 1 0 0 1 0 1.414l-4.586 4.586a1 1 0 0 1-1.414 0l-7-7A1 1 0 0 1 2 6.586V2z"/>
  <path d="M5.5 5a.5.5 0 1 1 0-1 .5.5 0 0 1 0 1zm0 1a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3zM1 7.086a1 1 0 0 0 .293.707L8.75 15.25l-.043.043a1 1 0 0 1-1.414 0l-7-7A1 1 0 0 1 0 7.586V3a1 1 0 0 1 1-1v5.086z"/>
</svg>
									    </div><!--//icon-holder-->

							        </div><!--//col-->

							        <div class="col-auto">
								        <h4 class="app-card-title">Ticket Name</h4>
							        </div><!--//col-->

                                     <div class="col-auto">
                                         <div class="item-label"><strong>Transfer Date:</strong> 20/12/2021</div>
							        </div><!--//col-->
                                             <div class="col-auto">
								          <div class="item-label"><strong>Creation Date:</strong> 20/12/2021</div>
							        </div><!--//col-->
						        </div><!--//row-->

						    </div><!--//app-card-header-->
						    <div class="app-card-body px-4 w-100">
							    <div class="item border-bottom py-3">
								    <div class="row justify-content-evenly align-items-center align-baseline align-items-baseline">
									    <div class="col-auto">
										    <div class="item-label mb-2"><strong>Priority</strong></div>
									    </div><!--//col-->
									    <div class="col">
                                            <div class="item-data"><span class="badge cel-bgprimary">High</span></div>
									    </div><!--//col-->
                                          <div class="col-auto">
										    <div class="item-label mb-2"><strong>Status</strong></div>
									    </div><!--//col-->
                                          <div class="col">
										    <div class="item-data"><span class="badge bg-success">Open</span> </div>
									    </div><!--//col-->
								    </div><!--//row-->
							    </div><!--//item-->
							    <div class="item border-bottom py-3">
								    <div class="row justify-content-evenly align-items-center align-baseline align-items-baseline">
									    <div class="col-auto">
										    <div class="item-label mb-2"><strong>Error Date</strong></div>
									    </div><!--//col-->
									    <div class="col">
                                            <div class="item-data">02/12/2020</div>
									    </div><!--//col-->
                                          <div class="col-auto">
										    <div class="item-label mb-2"><strong>Department</strong></div>
									    </div><!--//col-->
                                          <div class="col">
										    <div class="item-data">Operations</div>
									    </div><!--//col-->
								    </div><!--//row-->
							    </div><!--//item-->
							    <div class="item border-bottom py-3">
								    <div class="row justify-content-evenly align-items-center align-baseline align-items-baseline">
									    <div class="col-auto">
										    <div class="item-label mb-2"><strong>Error Date</strong></div>
									    </div><!--//col-->
									    <div class="col">
                                            <div class="item-data">02/12/2020</div>
									    </div><!--//col-->
                                          <div class="col-auto">
										    <div class="item-label mb-2"><strong>Department</strong></div>
									    </div><!--//col-->
                                          <div class="col">
										    <div class="item-data">Operations</div>
									    </div><!--//col-->
								    </div><!--//row-->
							    </div><!--//item-->
                                    <div class="item border-bottom py-3">
								    <div class="row justify-content-between align-items-center">
                                        <div class="col-auto">
                                             <a class="btn-md btn btn-success text-white" href="#">View <i class="bi bi-image"></i></a>
                                        </div>
									    <div class="col text-right">
                                            <a class="btn-md btn btn-primary cel-bgprimary" href="#">Action <i class="bi bi-arrow-right"></i></a>
									    </div><!--//col-->
								    </div><!--//row-->
							    </div><!--//item-->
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
