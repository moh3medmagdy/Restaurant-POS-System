<?php

namespace Aslam\Test\controller;

use Aslam\Test\model\User;
use Aslam\Test\public\Request;
use Aslam\Test\View;
use Exception;

class Register{
    private $userModel;

    public function __construct(){
        $this->userModel=new User();
    }
    public function showRegister(){
        View::Render('register.php');
    }
    public function handleRegister(){
        $userData=filter_input_array(INPUT_POST);
        if($this->userModel->findByUsername($userData['username'])){
            throw new Exception("user already exist");
        }
        $password_hash=password_hash($userData['password'],PASSWORD_BCRYPT);
        $user=[
            'username' => $userData['username'],
            'firstname' => $userData['username'],
            'lastname' => $userData['username'],
            'middlename' => $userData['username'],
            'password' => $password_hash,
        ];
        if($this->userModel->Register($user)){
             Request::redirect('login/showLogin');
        }else{
             Request::redirect('register/showRegister');

        }

    }
}
