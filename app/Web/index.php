<?php

define('ROOT_DIR', '../');

if (!file_exists(ROOT_DIR . 'config/config.php')) {
    die('Missing config/config.php. Please refer to the installation instructions.');
}

require_once(ROOT_DIR . 'Pages/LoginPage.php');
require_once(ROOT_DIR . 'Presenters/LoginPresenter.php');
require_once(ROOT_DIR . 'lib/Application/Authentication/namespace.php');

// Lógica de Auto-Login para usuário padrão
$server = ServiceLocator::GetServer();
$userSession = $server->GetUserSession();

//Verifica se o usuário não está logado e se não há parâmetros de login na URL ou no POST
if (!$userSession->IsLoggedIn() && !isset($_GET['redirect']) && !isset($_GET['login']) && !isset($_POST['login'])) {
    
    // Credenciais do auto-login
    $autoLoginUsername = 'visitante';
    $autoLoginPassword = 'visit';

    try {
        /** @var IAuthentication $authenticationPlugin */
        $authenticationPlugin = PluginManager::Instance()->LoadAuthentication();
        $authentication = new WebAuthentication($authenticationPlugin, $server);
        $isValid = $authentication->Validate($autoLoginUsername, $autoLoginPassword);

        if ($isValid) {
            // Faz o login do usuário
            $context = new WebLoginContext(new LoginData(false));
            $authentication->Login($autoLoginUsername, $context);
            
            // Redireciona diretamente para o dashboard
            header('Location: dashboard.php');
            exit;
        }
    } catch (Exception $e) {
        // Se ocorrer erro no auto-login, apenas registra e prossegue para a tela de login
        error_log('Erro ao tentar auto-login: ' . $e->getMessage());
    } 
}

$page = new LoginPage();

if ($page->LoggingIn()) {
    $page->Login();
}

if ($page->ChangingLanguage()) {
    $page->ChangeLanguage();
}

$page->PageLoad();