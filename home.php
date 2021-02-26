<?php
include "cel-plugins/library/config/database.php";
include "cel-plugins/library/config/functions.php";
include "cel-plugins/library/config/properties.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo $tagline .' | '. $sitename?></title>
<?php include "cel-plugins/library/includes/header.php"; ?>
    <link rel="stylesheet" type="text/css" href="cel-plugins/dist/vendor/lightbox">
</head>
<body>
<section class="cel-wrapper">

<div class="container cel-area">
         <div class="card cel-card shadow">
             <div class="card-header cel-card-header">
      <div class="card-title">
          <h2 class="text-center py-2 cel-tagline"><img src="<?php echo $favicon1; ?>" class="img-thumbnail img-fluid px-2" style="width: 50px; height: auto;"><?php echo $tagline
              ; ?></h2>

      </div>
             </div>

            <div class="card-body cel-fm-body py-3">
               <div class="row d-flex text-center">
                   <div class="col-md-6 py-3">
                       <a href="<?php echo $disErr; ?>" class="btn cel-primary">Dispense Error <i class="bi-arrow-right"></i></a>
                   </div>
                     <div class="col-md-6 py-3">
                       <a href="<?php echo $incSet?>" class="btn cel-primary">Incomplete Settlement <i class="bi-arrow-right"></i></a>
                   </div>
                       <div class="col-md-6 py-3">
                           <a href="<?php echo $wronPos?>" class="btn cel-primary">Wrong POS ID <i class="bi-arrow-right"></i></a>
                   </div>
                       <div class="col-md-6 py-3">
                       <a href="<?php echo $incLim?>" class="btn cel-primary">Increase Transfer Limit <i class="bi-arrow-right"></i></a>
                   </div>
                       <div class="col-md-6 py-3">
                       <a href="<?php echo $tranFail?>" class="btn cel-primary">Transfer Failure <i class="bi-arrow-right"></i></a>
                   </div>

               </div>
            </div>

         </div>

</div>

<?php include "cel-plugins/library/includes/footer.php"?>

