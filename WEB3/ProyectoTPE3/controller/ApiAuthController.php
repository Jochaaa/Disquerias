<?php
require_once 'models/UserModel.php';
require_once 'views/ApiView.php';
require_once 'helpers/AuthHelper.php';

class ApiAuthController {
    private $model;
    private $view;
    private $authHelper;

    public function __construct() {
        $this->model = new UserModel();
        $this->view = new ApiView();
        $this->authHelper = new AuthHelper();
    }

    public function getToken() {
        
        $auth_header = $_SERVER['HTTP_AUTHORIZATION'] ?? null;
        
        if (!$auth_header && isset($_SERVER['Authorization'])) {
            $auth_header = $_SERVER['Authorization'];
        }

        
        if (!$auth_header || strpos($auth_header, 'Basic ') !== 0) {
            $this->view->response("No se envió el encabezado de autorización Basic", 401);
            return;
        }
        
        $auth_header = explode(' ', $auth_header);
        $user_pass = base64_decode($auth_header[1]);
        $user_pass = explode(':', $user_pass);

        $username = $user_pass[0];
        $password = $user_pass[1];

        $user = $this->model->getUserByUsername($username);
        
        if ($user && $password == $user->password) {
            
            $token = $this->authHelper->createToken($user);
            
            $this->view->response(['token' => $token], 200);
        } else {
            $this->view->response("Usuario o contraseña incorrectos", 401);
        }
    }
}