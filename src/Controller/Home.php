<?php

namespace Aslam\Test\controller;

use Aslam\Test\View;

class Home{


    public function index(){
        View::Render('home.php');
    }
}



