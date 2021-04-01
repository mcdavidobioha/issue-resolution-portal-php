<nav id="app-nav-main" class="app-nav app-nav-main flex-grow-1">
    <ul class="app-menu list-unstyled accordion" id="menu-accordion">
        <li class="nav-item">
            <!--//Bootstrap Icons: https://icons.getbootstrap.com/ -->
            <a class="nav-link <?php if (basename($_SERVER['PHP_SELF']) == $home) echo 'active'; ?>"
               href="<?php echo $home; ?>">
						        <span class="nav-icon">
						        <svg width="1em" height="1em" viewBox="0 0 16 16" class="bi bi-house-door"
                                     fill="currentColor" xmlns="http://www.w3.org/2000/svg">
		  <path fill-rule="evenodd"
                d="M7.646 1.146a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 .146.354v7a.5.5 0 0 1-.5.5H9.5a.5.5 0 0 1-.5-.5v-4H7v4a.5.5 0 0 1-.5.5H2a.5.5 0 0 1-.5-.5v-7a.5.5 0 0 1 .146-.354l6-6zM2.5 7.707V14H6v-4a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 .5.5v4h3.5V7.707L8 2.207l-5.5 5.5z"/>
		  <path fill-rule="evenodd" d="M13 2.5V6l-2-2V2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5z"/>
		</svg>
						         </span>
                <span class="nav-link-text">Overview</span>
            </a><!--//nav-link-->
        </li><!--//Overview-->
        <li class="nav-item has-submenu">
            <a class="nav-link submenu-toggle  <?php if (basename($_SERVER['PHP_SELF']) == $viewTicket || basename($_SERVER['PHP_SELF']) == $createTicket || basename($_SERVER['PHP_SELF']) == $openTicket || basename($_SERVER['PHP_SELF']) == $processingTicket || basename($_SERVER['PHP_SELF']) == $transferedTicket || basename($_SERVER['PHP_SELF']) == $resolvedTicket) echo 'active'; ?>"
               href="#" data-toggle="collapse" data-target="#submenu-1" aria-expanded="false" aria-controls="submenu-1">
						        <span class="nav-icon">
	<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" fill="currentColor" class="bi bi-tags"
         viewBox="0 0 16 16">
  <path d="M3 2v4.586l7 7L14.586 9l-7-7H3zM2 2a1 1 0 0 1 1-1h4.586a1 1 0 0 1 .707.293l7 7a1 1 0 0 1 0 1.414l-4.586 4.586a1 1 0 0 1-1.414 0l-7-7A1 1 0 0 1 2 6.586V2z"/>
  <path d="M5.5 5a.5.5 0 1 1 0-1 .5.5 0 0 1 0 1zm0 1a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3zM1 7.086a1 1 0 0 0 .293.707L8.75 15.25l-.043.043a1 1 0 0 1-1.414 0l-7-7A1 1 0 0 1 0 7.586V3a1 1 0 0 1 1-1v5.086z"/>
</svg>
						         </span>
                <span class="nav-link-text">Tickets</span>
                <span class="submenu-arrow">
		                             <svg width="1em" height="1em" viewBox="0 0 16 16" class="bi bi-chevron-down"
                                          fill="currentColor" xmlns="http://www.w3.org/2000/svg">
	  <path fill-rule="evenodd"
            d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/>
	</svg>
	                             </span><!--//submenu-arrow-->
            </a><!--//nav-link-->
            <div id="submenu-1"
                 class="collapse <?php if (basename($_SERVER['PHP_SELF']) == $createTicket || basename($_SERVER['PHP_SELF']) == $openTicket || basename($_SERVER['PHP_SELF']) == $processingTicket || basename($_SERVER['PHP_SELF']) == $transferredTicket || basename($_SERVER['PHP_SELF']) == $resolvedTicket) echo 'show'; ?> submenu submenu-1 active"
                 data-parent="#menu-accordion" aria-expanded="true">
                <?php
                $id = $_SESSION['id'];
                $navbar = mysqli_query($link, "select * from irp92_users where id ='$id'");

                $rows = $navbar->fetch_assoc();
                ?>
                <ul class="submenu-list list-unstyled">

                    <li class="submenu-item"><a
                                class="submenu-link <?php if (basename($_SERVER['PHP_SELF']) == $createTicket) echo 'active'; ?>"
                                href="<?php echo $createTicket; ?>">Create </a></li>
                    <?php
                    $status = 1;
                    $query = mysqli_query($link, "select * from irp92_tickets where ticket_status = '$status'");
                    $count1 = mysqli_num_rows($query);
                    ?>
                    <li class="submenu-item"><a
                                class="submenu-link <?php if (basename($_SERVER['PHP_SELF']) == $openTicket) echo 'active'; ?>"
                                href="<?php echo $openTicket; ?>">Open
                            <span
                                    class="badge cel-bgprimary"><?php
                                if (isset($_SESSION['adlogin']) || isset($_SESSION['stlogin'])) {
                                    echo $count1;
                                }

                                if (isset($_SESSION['wlogin'])) {
                                    $ticket_st = 1;
                                    $result = $link->query("select * from irp92_tickets where ticket_status ='$ticket_st' and user_id = '" . $_SESSION['id'] . "'");
                                    $count5 = $result->num_rows;
                                    echo $count5;
                                }
                                ?></span></a></li>
                    <?php
                    $status = 2;
                    $query = mysqli_query($link, "select * from irp92_tickets where ticket_status = '$status'");
                    $count2 = mysqli_num_rows($query);
                    ?>
                    <li class="submenu-item"><a
                                class="submenu-link <?php if (basename($_SERVER['PHP_SELF']) == $processingTicket) echo 'active'; ?>"
                                href="<?php echo $processingTicket; ?>">Processing <span
                                    class="badge cel-bgprimary"><?php
                                if (isset($_SESSION['adlogin']) || isset($_SESSION['stlogin'])) {
                                    echo $count2;
                                }

                                if (isset($_SESSION['wlogin'])) {
                                    $ticket_st = 2;
                                    $result = $link->query("select * from irp92_tickets where ticket_status ='$ticket_st' and user_id = '" . $_SESSION['id'] . "'");
                                    $count2 = $result->num_rows;
                                    echo $count2;
                                }

                                ?></span></a></li><?php
                    $status = 3;
                    $chk = mysqli_query($link, "select * from irp92_tickets where ticket_status = '$status'");
                    $count = mysqli_num_rows($chk);

                    ?>
                    <li class="submenu-item"><a
                                class="submenu-link <?php if (basename($_SERVER['PHP_SELF']) == $resolvedTicket) echo 'active'; ?>"
                                href="<?php echo $resolvedTicket; ?>">Resolved <span
                                    class="badge cel-bgprimary"><?php
                                if (isset($_SESSION['adlogin']) || isset($_SESSION['stlogin'])) {
                                    echo $count;
                                }
                                if (isset($_SESSION['wlogin'])) {
                                    $ticket_st = 3;
                                    $result = $link->query("select * from irp92_tickets where ticket_status ='$ticket_st' and user_id = '" . $_SESSION['id'] . "'");
                                    $count = $result->num_rows;
                                    echo $count;
                                }

                                ?></span></a></li>
                    <?php
                    if (isset($_SESSION['stlogin']) || isset($_SESSION['adlogin'])) {
                        $query = $link->query("select * from irp92_users where  id = '" . $_SESSION['id'] . "'");
                        $record = $query->fetch_assoc();
                        $userdept = $record['department_id'];
                        $chk = mysqli_query($link, "select * from irp92_transferredticket where trans_dept  ='$userdept'");
                        $count4 = mysqli_num_rows($chk);

                        $rec = $link->query("select * from irp92_transferredticket");
                        $count3 = mysqli_num_rows($query);
                        ?>
                        <li class="submenu-item"><a
                                    class="submenu-link <?php if (basename($_SERVER['PHP_SELF']) == $transferredTicket) echo 'active'; ?>"
                                    href="<?php echo $transferredTicket; ?>">Transferred <span
                                        class="badge cel-bgprimary"><?php
                                    if ($rows['acc_role'] == 2) {
                                        echo $count4;
                                    } elseif ($rows['acc_role'] == 1) {
                                        echo $count3;
                                    } ?></span></a></li>
                    <?php } ?>

                </ul>
            </div>
        </li><!--//Tickets-->
        <?php if (isset($_SESSION['adlogin']) || isset($_SESSION['stlogin'])) { ?>
            <li class="nav-item">
                <!--//Bootstrap Icons: https://icons.getbootstrap.com/ -->
                <a class="nav-link  <?php if (basename($_SERVER['PHP_SELF']) == $reports) echo 'active'; ?>"
                   href="<?php echo $reports; ?>">
						        <span class="nav-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" fill="currentColor"
                   class="bi bi-file-earmark-text" viewBox="0 0 16 16">
  <path d="M5.5 7a.5.5 0 0 0 0 1h5a.5.5 0 0 0 0-1h-5zM5 9.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5zm0 2a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5z"/>
  <path d="M9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V4.5L9.5 0zm0 1v2A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5z"/>
</svg>
						         </span>
                    <span class="nav-link-text">
                                      <?php
                                      if ($rows['acc_role'] == 1) echo 'Manage'
                                      ?>
                                    Reports</span>
                </a><!--//nav-link-->
            </li><!--/Reports-->
        <?php } ?>
        <?php
        if (isset($_SESSION['adlogin'])) {
            ?>
            <li class="nav-item">
                <!--//Bootstrap Icons: https://icons.getbootstrap.com/ -->
                <a class="nav-link  <?php if (basename($_SERVER['PHP_SELF']) == $mgtforms) echo 'active'; ?>"
                   href="<?php echo $mgtforms; ?>">
						        <span class="nav-icon">
         	<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" fill="currentColor" class="bi bi-file-text"
                 viewBox="0 0 16 16">
  <path d="M5 4a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1H5zm-.5 2.5A.5.5 0 0 1 5 6h6a.5.5 0 0 1 0 1H5a.5.5 0 0 1-.5-.5zM5 8a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1H5zm0 2a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1H5z"/>
  <path d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2zm10-1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1z"/>
</svg>
						         </span>
                    <span class="nav-link-text">Manage Forms</span>
                </a><!--//nav-link-->
            </li><!--//Manage Forms-->


            <li class="nav-item">
                <!--//Bootstrap Icons: https://icons.getbootstrap.com/ -->
                <a class="nav-link  <?php if (basename($_SERVER['PHP_SELF']) == $mgtdept) echo 'active'; ?>"
                   href="<?php echo $mgtdept; ?>">
						        <span class="nav-icon">
        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" fill="currentColor" class="bi bi-grid-1x2"
             viewBox="0 0 16 16">
  <path d="M6 1H1v14h5V1zm9 0h-5v5h5V1zm0 9v5h-5v-5h5zM0 1a1 1 0 0 1 1-1h5a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H1a1 1 0 0 1-1-1V1zm9 0a1 1 0 0 1 1-1h5a1 1 0 0 1 1 1v5a1 1 0 0 1-1 1h-5a1 1 0 0 1-1-1V1zm1 8a1 1 0 0 0-1 1v5a1 1 0 0 0 1 1h5a1 1 0 0 0 1-1v-5a1 1 0 0 0-1-1h-5z"/>
</svg>
						         </span>
                    <span class="nav-link-text">
                                    Manage Departments</span>
                </a><!--//nav-link-->
            </li><!--/Manage Departments-->
        <?php } ?>
        <li class="nav-item">
            <!--//Bootstrap Icons: https://icons.getbootstrap.com/ -->
            <a class="nav-link  <?php if (basename($_SERVER['PHP_SELF']) == $notifications) echo 'active'; ?>"
               href="<?php echo $notifications; ?>">
						        <span class="nav-icon">
                        <svg width="1em" height="1em" viewBox="0 0 16 16" class="bi bi-bell icon"
                             fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2z"/>
                                    <path fill-rule="evenodd"
                                          d="M8 1.918l-.797.161A4.002 4.002 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4.002 4.002 0 0 0-3.203-3.92L8 1.917zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5.002 5.002 0 0 1 13 6c0 .88.32 4.2 1.22 6z"/>
                                </svg>
						         </span>
                <span class="nav-link-text">Notifications</span>
            </a><!--//nav-link-->
        </li><!--//Notifications-->
        <?php
        if (isset($_SESSION['adlogin'])) {
            ?>
            <li class="nav-item">
                <!--//Bootstrap Icons: https://icons.getbootstrap.com/ -->
                <a class="nav-link  <?php if (basename($_SERVER['PHP_SELF']) == $mgtstaff) echo 'active'; ?>"
                   href="<?php echo $mgtstaff; ?>">
						        <span class="nav-icon">
                   	<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" fill="currentColor"
                         class="bi bi-people" viewBox="0 0 16 16">
  <path d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1h8zm-7.978-1A.261.261 0 0 1 7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002a.274.274 0 0 1-.014.002H7.022zM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0zM6.936 9.28a5.88 5.88 0 0 0-1.23-.247A7.35 7.35 0 0 0 5 9c-4 0-5 3-5 4 0 .667.333 1 1 1h4.216A2.238 2.238 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816zM4.92 10A5.493 5.493 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275zM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0zm3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/>
</svg>
						         </span>
                    <span class="nav-link-text">Manage Users</span>
                </a><!--//nav-link-->
            </li><!--//Manage users-->
        <?php } ?>
        <?php
        if (isset($_SESSION['adlogin'])) {
            ?>
            <li class="nav-item">
                <!--//Bootstrap Icons: https://icons.getbootstrap.com/ -->
                <a class="nav-link  <?php if (basename($_SERVER['PHP_SELF']) == $mgtacc) echo 'active'; ?>"
                   href="<?php echo $mgtacc; ?>">
						        <span class="nav-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" fill="currentColor" class="bi bi-person"
                 viewBox="0 0 16 16">
  <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z"/>
</svg>
						         </span>
                    <span class="nav-link-text">Account</span>
                </a><!--//nav-link-->
            </li><!--//Account-->
        <?php } ?>
        <?php
        if (isset($_SESSION['stlogin'])) {
            ?>
            <li class="nav-item">
                <!--//Bootstrap Icons: https://icons.getbootstrap.com/ -->
                <a class="nav-link  <?php if (basename($_SERVER['PHP_SELF']) == $ssettings) echo 'active'; ?>"
                   href="<?php echo $ssettings; ?>">
						        <span class="nav-icon">
               <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" fill="currentColor" class="bi bi-gear"
                    viewBox="0 0 16 16">
  <path d="M8 4.754a3.246 3.246 0 1 0 0 6.492 3.246 3.246 0 0 0 0-6.492zM5.754 8a2.246 2.246 0 1 1 4.492 0 2.246 2.246 0 0 1-4.492 0z"/>
  <path d="M9.796 1.343c-.527-1.79-3.065-1.79-3.592 0l-.094.319a.873.873 0 0 1-1.255.52l-.292-.16c-1.64-.892-3.433.902-2.54 2.541l.159.292a.873.873 0 0 1-.52 1.255l-.319.094c-1.79.527-1.79 3.065 0 3.592l.319.094a.873.873 0 0 1 .52 1.255l-.16.292c-.892 1.64.901 3.434 2.541 2.54l.292-.159a.873.873 0 0 1 1.255.52l.094.319c.527 1.79 3.065 1.79 3.592 0l.094-.319a.873.873 0 0 1 1.255-.52l.292.16c1.64.893 3.434-.902 2.54-2.541l-.159-.292a.873.873 0 0 1 .52-1.255l.319-.094c1.79-.527 1.79-3.065 0-3.592l-.319-.094a.873.873 0 0 1-.52-1.255l.16-.292c.893-1.64-.902-3.433-2.541-2.54l-.292.159a.873.873 0 0 1-1.255-.52l-.094-.319zm-2.633.283c.246-.835 1.428-.835 1.674 0l.094.319a1.873 1.873 0 0 0 2.693 1.115l.291-.16c.764-.415 1.6.42 1.184 1.185l-.159.292a1.873 1.873 0 0 0 1.116 2.692l.318.094c.835.246.835 1.428 0 1.674l-.319.094a1.873 1.873 0 0 0-1.115 2.693l.16.291c.415.764-.42 1.6-1.185 1.184l-.291-.159a1.873 1.873 0 0 0-2.693 1.116l-.094.318c-.246.835-1.428.835-1.674 0l-.094-.319a1.873 1.873 0 0 0-2.692-1.115l-.292.16c-.764.415-1.6-.42-1.184-1.185l.159-.291A1.873 1.873 0 0 0 1.945 8.93l-.319-.094c-.835-.246-.835-1.428 0-1.674l.319-.094A1.873 1.873 0 0 0 3.06 4.377l-.16-.292c-.415-.764.42-1.6 1.185-1.184l.292.159a1.873 1.873 0 0 0 2.692-1.115l.094-.319z"/>
</svg>
						         </span>
                    <span class="nav-link-text">Settings</span>
                </a><!--//nav-link-->
            </li><!--//Settings-->
        <?php } ?>
    </ul><!--//app-menu-->
</nav><!--//app-nav-->


<div class="app-sidepanel-footer">
    <nav class="app-nav app-nav-footer">
        <ul class="app-menu footer-menu list-unstyled">
            <?php
            if (isset($_SESSION['adlogin'])) {
                ?>
                <li class="nav-item">
                    <!--//Bootstrap Icons: https://icons.getbootstrap.com/ -->
                    <a class="nav-link  <?php if (basename($_SERVER['PHP_SELF']) == $ssettings) echo 'active'; ?>"
                       href="<?php echo $gsettings; ?>">
						        <span class="nav-icon">
               <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" fill="currentColor" class="bi bi-gear"
                    viewBox="0 0 16 16">
  <path d="M8 4.754a3.246 3.246 0 1 0 0 6.492 3.246 3.246 0 0 0 0-6.492zM5.754 8a2.246 2.246 0 1 1 4.492 0 2.246 2.246 0 0 1-4.492 0z"/>
  <path d="M9.796 1.343c-.527-1.79-3.065-1.79-3.592 0l-.094.319a.873.873 0 0 1-1.255.52l-.292-.16c-1.64-.892-3.433.902-2.54 2.541l.159.292a.873.873 0 0 1-.52 1.255l-.319.094c-1.79.527-1.79 3.065 0 3.592l.319.094a.873.873 0 0 1 .52 1.255l-.16.292c-.892 1.64.901 3.434 2.541 2.54l.292-.159a.873.873 0 0 1 1.255.52l.094.319c.527 1.79 3.065 1.79 3.592 0l.094-.319a.873.873 0 0 1 1.255-.52l.292.16c1.64.893 3.434-.902 2.54-2.541l-.159-.292a.873.873 0 0 1 .52-1.255l.319-.094c1.79-.527 1.79-3.065 0-3.592l-.319-.094a.873.873 0 0 1-.52-1.255l.16-.292c.893-1.64-.902-3.433-2.541-2.54l-.292.159a.873.873 0 0 1-1.255-.52l-.094-.319zm-2.633.283c.246-.835 1.428-.835 1.674 0l.094.319a1.873 1.873 0 0 0 2.693 1.115l.291-.16c.764-.415 1.6.42 1.184 1.185l-.159.292a1.873 1.873 0 0 0 1.116 2.692l.318.094c.835.246.835 1.428 0 1.674l-.319.094a1.873 1.873 0 0 0-1.115 2.693l.16.291c.415.764-.42 1.6-1.185 1.184l-.291-.159a1.873 1.873 0 0 0-2.693 1.116l-.094.318c-.246.835-1.428.835-1.674 0l-.094-.319a1.873 1.873 0 0 0-2.692-1.115l-.292.16c-.764.415-1.6-.42-1.184-1.185l.159-.291A1.873 1.873 0 0 0 1.945 8.93l-.319-.094c-.835-.246-.835-1.428 0-1.674l.319-.094A1.873 1.873 0 0 0 3.06 4.377l-.16-.292c-.415-.764.42-1.6 1.185-1.184l.292.159a1.873 1.873 0 0 0 2.692-1.115l.094-.319z"/>
</svg>
						         </span>
                        <span class="nav-link-text">Settings</span>
                    </a><!--//nav-link-->
                </li><!--//Settings-->
            <?php } ?>
            <li class="nav-item">
                <!--//Bootstrap Icons: https://icons.getbootstrap.com/ -->
                <a class="nav-link" href="<?php echo $logout; ?>">
						        <span class="nav-icon">
<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" fill="currentColor" class="bi bi-power"
     viewBox="0 0 16 16">
  <path d="M7.5 1v7h1V1h-1z"/>
  <path d="M3 8.812a4.999 4.999 0 0 1 2.578-4.375l-.485-.874A6 6 0 1 0 11 3.616l-.501.865A5 5 0 1 1 3 8.812z"/>
</svg>
						         </span>
                    <span class="nav-link-text">Logout</span>
                </a><!--//nav-link-->
            </li><!--//logout-->
        </ul><!--//footer-menu-->
    </nav>
</div><!--//app-sidepanel-footer-->
