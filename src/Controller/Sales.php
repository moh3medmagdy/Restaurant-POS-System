<?php

namespace Aslam\Test\controller;

use Aslam\Test\model\Category;
use Aslam\Test\model\menu;
use Aslam\Test\model\Order;
use Aslam\Test\View;
use Aslam\Test\public\Session;



class Sales{
   private $categoryModel;
   private $menuModel;
   private $orderModel;
   private $session;

    public function __construct(){
        $this->categoryModel=new Category();
        $this->menuModel=new menu();
        $this->orderModel=new Order();
        $this->session=new Session();
    }

    public function index(){
        $allCategories=$this->categoryModel->getAllCategories();
        $allMenues=$this->menuModel->getAllMenues();

        View::Render('sales.php',['allCategories'=>$allCategories,'allMenus'=>$allMenues]);
    }
    public function  makeOrder() {
        $orderData=filter_input_array(INPUT_POST);
        $orderData['user_id']=$this->session->getSession('user_id');
      echo  $this->orderModel->placeOrder($orderData);  
    }
    public function showReceipt($id){
         $orderList = $this->orderModel->getOrderDetail($id);
        $orderItem = $this->orderModel->getOrderItemDetail($id);
        $processedBy = $this->session->getSession('user_name');
         View::Render('receipt.php',['orderList'=>$orderList,'orderItem'=>$orderItem,'processdBy'=>$processedBy]);
    }
    
}

