<?php
date_default_timezone_set('Africa/Lagos');
//Site Default
$site = getenv('PORTAL_NAME') ?: 'Issue Resolution Portal';
$sitename = $site;
$sitemail = getenv('PORTAL_FROM_EMAIL') ?: 'portal@example.invalid';
$tagline = 'Track and resolve support tickets';
$siteurl = rtrim(getenv('PORTAL_URL') ?: 'http://127.0.0.1:8000', '/') . '/';
define('SITEURL', $siteurl);
$pageTitle = ucwords(str_replace(array('-', '/', '.php'), array(' '), basename($_SERVER['PHP_SELF']))) . ' | ' . ' ' . $sitename;
$breadcrumb = ucwords(str_replace(array('-', '/', '.php'), array(' '), basename($_SERVER['PHP_SELF'])));

$favicon1 = 'cel-plugins/dist/img/favicon.png';
$favicon2 = '../../cel-plugins/dist/img/favicon.png';
$favicon3 = '../cel-plugins/dist/img/favicon.png';
$avatar = '../../cel-plugins/dist/cel-app/images/users/avatar.jpg';
$avatar2= 'cel-plugins/dist/cel-app/images/users/avatar.jpg';
//Constant Paths
define('PATH_DEFAULT', '../../cel-plugins/');
define('PATH_DEFAULT2', '../cel-plugins/');
define('PATH_ONE', '../../cel-plugins/dist/');
define('PATH_TWO', '../cel-plugins/dist/');
define('PATH_THREE', 'cel-plugins/dist/');

//home default

$disErr ='dispense-error.php';
$incSet ='incomplete-settlement.php';
$wronPos ='dispense-error.php';
$incLim ='increase-transfer-limit.php';
$tranFail ='transfer-failure.php';
$login = $_SERVER['HTTP_HOST'].'/login.php';
$mtpage = 'projects/active/celeris-cms/maintenance.php';
define('dispensError', 'forms/dispense-error/dispense-error.php');

define('incompleteSet','forms/settlement/incomplete-settlement.php');

define('transferLimit', 'forms/transfer/increase-transfer-limit.php');

define('transferFail', 'forms/transfer/transfer-failure.php');

define('wrongPos', 'forms/pos/wrong-pos-id-form.php');



//Staff Dashboard

$stlogin = empty($_SESSION['stlogin']);

$welcomeMsg = 'Welcome';

$home = 'index.php';

$viewTicket = 'view-ticket.php';

$createTicket = 'create-ticket.php';

$openTicket = 'open-ticket.php';

$processingTicket = 'processing-ticket.php';

$transferredTicket = 'transferred-ticket.php';

$resolvedTicket = 'resolved-ticket.php';

$ssettings = 'settings.php';

$notifications = 'notifications.php';

$reports = 'ticket-reports.php';

$logout = 'logout.php';


//Admin

$mgtstaff = 'manage-users.php';
$mgtacc = 'manage-account.php';
$mgtforms = 'manage-forms.php';
$mgtdept = 'manage-departments.php';
$gsettings = 'general-settings.php';
