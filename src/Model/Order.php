<?php

namespace Aslam\Test\model;

use Aslam\Test\public\Model;
use Aslam\Test\public\Session;

class Order extends Model{

                protected $tableName="order_list";
                protected $tableName2="order_items";

              //  private $session;

                public function __construct(){
                    parent::__construct();
                    //$this->session=new Session();
                }

                public function placeOrder($data) {
                   
                    $data['code']=$this->generateCode();
                    $data['queue']=$this->extractQueue($data['code']);
                    $orderListResult=$this->insertOrderList($data);
                    if ($orderListResult['success']== true)
                    {
                    $orderId=$orderListResult['order_id'];
                    $orderItemResult=$this->insertItemResults($data,$orderId);
                                if($orderItemResult['success']==true){
                                    return json_encode([
                                    'status' => 'success',
                                    'msg' => 'order has been enterd',
                                    'order_id' => $orderId,
                                    ]);

                                }else{
                                     return json_encode([
                                    'status' => 'fail',
                                    'msg' => 'order has not been enterd',
                                    'error' => $orderItemResult['error'],
                                    ]);
                                }

                    }else{
                        return json_encode([
                        'status' => 'fail',
                        'msg' => 'order has not been enterd',
                        'error' => $orderListResult['error'],

                        ]);
                    }        
                }

                private function insertOrderList($data){
                    $orderFields=['code','queue','total_amount','tenderd_amount','user_id'];
                    
                    
                    $fields=[];
                    $placeHolder=[];
                    foreach($data as $key=>$value){
                        if(in_array($key,$orderFields) && !is_array($value)){
                            $fields[]=$key;
                            $placeHolder[]=":{$key}";
                        }

                }
                $query = "INSERT INTO $this->tableName (" . implode(',', $fields) . ") 
                  VALUES (" . implode(',', $placeHolder) . ")";
                $this->query($query);
                foreach($data as $key => $value)            
                if(in_array($key,$orderFields) && !is_array($value)){
                    $this->bind($key,$value);
                }
                $success=$this->execute();
                if ($success){
                    return ['success'=>true,'order_id'=>$this->connection->lastInsertId()];
                }
                else{
                    return ['success'=>false,'error'=>$this->connection->errorInfo()];

                }
            }

               private function insertItemResults($orderData,$order_id){
                            $data ='';
                            foreach($orderData['menu_id'] as $key=>$value){
                                if (!empty($data)){
                                    $data .=',';
                                }
                               $data .= "('{$order_id}','{$orderData['menu_id'][$key]}' ,
                              '{$orderData['price'][$key]}','{$orderData['quantity'][$key]}')";
                            } 
                            $query="INSERT INTO $this->tableName2 (order_id,menu_id,price,quantity) VALUES $data";
                            $this->query($query);
                            $success=$this->execute();
                            if($success){
                                return ['success'=>true];
                            }else{
                                 return ['success'=>false,'error'=>$this->connection->errorInfo()];
                               
                            }     

                        }


                private function generateCode(){
                    $prefix = date('ymd');
                    $code =sprintf("%05d",1);
                    while(true){
                        $query= "SELECT * FROM $this->tableName WHERE code ='{$prefix}{$code}'";
                        $this->query($query);
                        $row=$this->single();
                        if($row){
                            $code =sprintf("%.05d",$code + 1);
                        }else{
                            return $prefix . $code;
                        }
                    }
                }
                private function extractQueue($code){
                    return substr($code,-5);
                }
                public function getOrders(){
                    $query ="SELECT * FROM $this->tableName";    // where user_id = $user_id
                     $this->query($query);
                    return $this->resultSet(); 
                }
                public function getOrderDetail($id){
                    $query ="SELECT * FROM $this->tableName WHERE id =$id ";
                    $this->query($query);
                    return $this->single();
                }
               public function getOrderItemDetail($id){
                $query ="SELECT oi. *,concat(ml.code,'-',ml.name) as item
                 FROM order_items oi JOIN menu_list ml ON oi.menu_id = ml.id WHERE oi.order_id =$id ";
                 $this->query($query);
                return $this->single();
              
               } 
               public function deleteOrder($id){
                $query ="DELETE FROM $this->tableName WHERE id =$id";
                $this->query($query);
                return $this->execute();
               }
               


}     