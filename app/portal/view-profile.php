<?php
include "../../cel-plugins/library/config/functions.php";
include "../../cel-plugins/library/config/properties.php";
checkstlogin();
maintain($link);
notfound();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo "$pageTitle" ?></title>
    <?php include "../../cel-plugins/library/includes/app/head.php" ?>

</head>

<body class="app">

<?php include "../../cel-plugins/library/includes/app/top-nav.php" ?>
<div class="loading" id="loader">Loading</div>
<div class="app-wrapper">
<?php
                                $id = intval($_GET['id']);
                                $query = mysqli_query($link, "select irp92_users.*, irp92_department.dept_name as deptname from irp92_users left join irp92_department on irp92_users.department_id = irp92_department.id where irp92_users.id='$id'");
                                $rows = mysqli_fetch_array($query);
                                ?>
    <div class="app-content pt-3 p-md-3 p-lg-4">
        <div class="container-xl">
<div class="d-flex justify-content-between align-items-baseline">
            <h1 class="app-page-title"><?php echo $breadcrumb .' - '.$rows['firstname'].' '.$rows['lastname']; ?></h1>
            <small>
                <div class="item-label"><strong>User ID:</strong> <?php echo str_pad($rows['id'], 4, '0', STR_PAD_LEFT);  ?></div>
            </small>
        </div>
            <hr class="mb-4">

            <div class="row gy-4">
                <div class="col-12 col-lg-12">
                    <div class="app-card app-card-account shadow-sm d-flex flex-column align-items-start">

                        <div class="app-card-header p-3 border-bottom-2 cel-card-header text-white bg-secondary" style="width: 100%;">
                            <div class="row  justify-content-between align-items-baseline gx-3">
                                <div class="col-auto text-right">
                                    <div class="item-label "><strong class="mr-1">Registration date
                                            date:-</strong><?php echo date('D, d-M-Y', strtotime($rows['create_date'])); ?>
                                    </div>
                                </div><!--//col-->



                            </div><!--//row-->

                        </div><!--//app-card-header-->
                        <div class="app-card-body px-4 w-100 d-none">
                            <div class="item border-bottom py-3">
                                <div class="row justify-content-evenly align-items-center align-baseline align-items-baseline">
                                    <div class="col-auto">
                                        <div class="item-label mb-2"><strong>Priority</strong></div>
                                    </div><!--//col-->
                                    <div class="col">

                                    </div><!--//col-->
                                    <div class="col-auto">
                                        <div class="item-label mb-2"><strong>Status</strong></div>
                                    </div><!--//col-->
                                    <div class="col">

                                    </div><!--//col-->

                                         <div class="col-auto">
                                        <div class="item-label mb-2"><strong>Transfer status</strong></div>
                                    </div><!--//col-->
                                    <div class="col">
                                                <div class='item-data'><span class='badge bg-primary  py-2 text-capitalize'></span></div>
                                    </div><!--//col-->

                                </div><!--//row-->
                            </div><!--//item-->
                            <div class="item border-bottom py-3">
                                <div class="row justify-content-evenly align-items-center align-baseline align-items-baseline">
                                    <div class="col-auto">
                                        <div class="item-label mb-2"><strong>Transaction Date</strong></div>
                                    </div><!--//col-->
                                    <div class="col">
                                        <div class="item-data"></div>
                                    </div><!--//col-->


                                    <div class="col-auto">
                                        <div class="item-label mb-2"><strong>Department</strong></div>
                                    </div><!--//col-->
                                    <div class="col">
                                        <div class="item-data"></div>
                                    </div><!--//col-->

                                </div><!--//row-->
                            </div><!--//item-->

                            <div class="item border-bottom py-3">
                                <div class="row justify-content-evenly align-items-baseline">
                                    <div class="col-auto">
                                        <div class="item-label mb-2"><strong>Wallet ID</strong></div>
                                    </div><!--//col-->
                                    <div class="col">
                                        <div class="item-data"></div>
                                    </div><!--//col-->
                                    <div class="col-auto">
                                        <div class="item-label mb-2"><strong>Amount</strong></div>
                                    </div><!--//col-->
                                    <div class="col">
                                        <div class="item-data">
                                           </div>
                                    </div><!--//col-->
                                    <div class="col-auto">
                                        <div class="item-label mb-2"><strong>Card Last Six & Last Four</strong></div>
                                    </div><!--//col-->
                                    <div class="col">
                                        <div class="item-data"></div>
                                    </div><!--//col-->
                                </div><!--//row-->
                            </div><!--//item-->

                            <div class="item border-bottom py-3">

                                <div class="row justify-content-evenly align-items-baseline">

                                    <div class="col-auto">
                                        <div class="item-label mb-2"><strong>Comment</strong></div>
                                    </div><!--//col-->
                                    <div class="col">
                                        <div class="item-data"></div>
                                    </div><!--//col-->

                                      <div class="col-auto">

                                        <div class="item-label mb-2"><strong>Remarks</strong></div>
                                    </div><!--//col-->

                                    <div class="col">
                                        <div class="item-data"></div>
                                    </div><!--//col-->

                                      <div class="col-auto">

                                        <div class="item-label mb-2"><strong>Report Remarks</strong></div>
                                    </div><!--//col-->

                                    <div class="col">
                                        <div class="item-data"></div>
                                    </div><!--//col-->

                                </div><!--//row-->

                            </div><!--//item-->

                            <div class="item border-bottom py-3">
                                <div class="row justify-content-between align-items-center">

                                    <div class="col-auto">
                                            <a class="btn btn-primary cel-bgprimary text-white" data-animation-effect="true"  href="../../cel-plugins/dist/cel-app/images/uploads/forms/" data-fancybox="gallery" data-caption="" data-options='{}'>View <i class="bi bi-image"></i></a>
                                    </div>

                                    <div class="col-auto">
                                            <a class="btn btn-primary cel-bgprimary text-white" data-animation-effect="true"  href="../../cel-plugins/dist/cel-app/images/uploads/forms/" data-fancybox="gallery" data-caption="" data-options='{}'>View Report File <i class="bi bi-image"></i></a>
                                    </div>

                                    <div class="col-auto text-center">
                                     <a data-fancybox data-type="iframe" href="transfer-ticket.php?id=<?php echo $rows['id'];?>" class="btn-md btn btn-primary cel-bgprimary fancybox">Transfer Ticket <i
                                                    class="bi bi-arrow-left-right"></i></a>
                                    </div>

                                    <div class="col text-right">

                                              <a data-fancybox data-type="iframe" href="generate-report.php?id=<?php echo $rows['id'];?>" class="btn-md btn btn-primary cel-bgprimary fancybox">
         Generate Report <i class="bi bi-file-text-fill"></i>
          </a>

 <a data-fancybox data-type="iframe" href="update-ticket.php?id=<?php echo $rows['id'];?>" class="btn-md btn btn-primary cel-bgprimary fancybox">
    Action <i class="bi bi-arrow-right-short"></i></a>


                                         <a data-fancybox data-type="iframe" href="update-ticket.php?id=<?php echo $rows['id'];?>" class="btn-md btn btn-primary cel-bgprimary fancybox">
    Action <i class="bi bi-arrow-right-short"></i></a>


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
    <script>

    </script>

    <?php include "../../cel-plugins/library/includes/app/footer.php" ?>
