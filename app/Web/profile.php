<?php

define('ROOT_DIR', '../');

require_once(ROOT_DIR . 'Pages/ProfilePage.php');
require_once(ROOT_DIR . 'lib/Application/Authentication/namespace.php');

$server = ServiceLocator::GetServer();
$userSession = $server->GetUserSession();

if(empty($userSession) || $userSession->UserId == 1) {
    header('Location: schedule.php');
    exit;
}

$page = new SecureActionPageDecorator(new ProfilePage());
$page->PageLoad();
