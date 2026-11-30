<header class="app-header fixed-top">
    <div class="app-header-inner">
        <div class="container-fluid py-2">
            <div class="app-header-content">

                <div class="row justify-content-between align-items-center">

                    <div class="col-auto">
                        <a id="sidepanel-toggler" class="sidepanel-toggler d-inline-block d-xl-none" href="#">
                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 30 30"
                                 role="img"><title>Menu</title>
                                <path stroke="currentColor" stroke-linecap="round" stroke-miterlimit="10"
                                      stroke-width="2" d="M4 7h22M4 15h22M4 23h22"></path>
                            </svg>
                        </a>
                    </div><!--//col-->

                    <div class="app-utilities col-auto">
                        <div class="app-utility-item">
                            <?php

                            $id = $_SESSION['id'];
                            $query = mysqli_query($link, "select * from irp92_users where id ='$id' ");
                            $record = mysqli_fetch_array($query);
                            ?>
                            <p><?php
                                if (isset($_SESSION['stlogin']) || isset($_SESSION['adlogin'])){
                                echo ucwords($record['firstname'].' '.$record['lastname']); }


                                ?></p>


                        </div>
                        <div class="app-utility-item app-notifications-dropdown dropdown">
                            <a href="#" class="dropdown-toggle d-toggle no-toggle-arrow"
                               data-toggle="dropdown"
                               title="Notifications" id="noti_count">
                                <svg width="1em" height="1em" viewBox="0 0 16 16" class="bi bi-bell icon"
                                     fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2z"/>
                                    <path fill-rule="evenodd"
                                          d="M8 1.918l-.797.161A4.002 4.002 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4.002 4.002 0 0 0-3.203-3.92L8 1.917zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5.002 5.002 0 0 1 13 6c0 .88.32 4.2 1.22 6z"/>
                                </svg>
                                <span class="icon-badge count">0</span>

                            </a><!--//dropdown-toggle-->

                            <div class="dropdown-menu p-0" aria-labelledby="notifications-dropdown-toggle">
                                <div class="dropdown-menu-header p-3">
                                    <h5 class="dropdown-menu-title mb-0">Notifications</h5>
                                </div><!--//dropdown-menu-title-->
                           			        <div class="dropdown-menu-content">

						        </div><!--//dropdown-menu-content-->



                                <div class="dropdown-menu-footer p-2 text-center">
                                    <a href="<?php echo $notifications; ?>">View all</a>
                                </div>

                            </div><!---//dropdown-menu-->
                        </div><!---//app-utility-item-->

                        <div class="app-utility-item app-user-dropdown dropdown">
                            <?php
                            $query = mysqli_query($link, "select * from irp92_users where id = '".$_SESSION['id']."'");
                            $rows = $query->fetch_assoc();
                            if (isset($_SESSION['stlogin']) || isset($_SESSION['adlogin'])){
                            if ($rows['avatar'] == " "){
                            ?>
                                <a href="#"><img src="<?php echo $avatar ?>" class="rounded-circle" alt="user profile"></a>
                            <?php }
                            else {
                            ?><a href="#"><img src="<?php echo $rows['avatar'] ?>" class="rounded-circle" alt="user profile"></a>

                            <?php }} ?>
                            <?php
                            if (isset($_SESSION['wlogin'])){
                            ?>
                            <a href="#"><img src="<?php echo $avatar ?>" class="rounded-circle" alt="user profile"></a>
                            <?php } ?>
                        </div><!--//app-user-dropdown-->
                    </div><!--//app-utilities-->
                </div><!--//row-->
            </div><!--//app-header-content-->
                           <?php
     $maint = mysqli_query($link, "select * from irp92_settings");

    $rows = $maint->fetch_assoc();

    if ($rows['maintenance'] == 1 && isset($_SESSION['adlogin'])) {
    ?>
    <div class="alert alert-secondary text-center font-weight-bold" role="alert">Maintenance Mode is Enabled</div>
            <?php } ?>
        </div><!--//container-fluid-->
    </div><!--//app-header-inner-->
    <div id="app-sidepanel" class="app-sidepanel">
        <div id="sidepanel-drop" class="sidepanel-drop"></div>
        <div class="sidepanel-inner d-flex flex-column">
            <a href="#" id="sidepanel-close" class="sidepanel-close d-xl-none">&times;</a>
            <div class="app-branding">
                <a class="app-logo" href="<?php echo $home; ?>"><img class="logo-icon mr-2"
                                                          src="<?php echo $favicon2; ?>"
                                                          alt="logo"><span class="logo-text"><?php echo $site; ?></span></a>

            </div><!--//app-branding-->

            <?php include "navbar.php" ?>

        </div><!--//sidepanel-inner-->
    </div><!--//app-sidepanel-->
</header><!--//app-header-->
