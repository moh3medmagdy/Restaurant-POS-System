<?php

namespace Aslam\Test\Model;

use Aslam\Test\public\Model;

class Kitchen extends Model{
    public function getOrders($listed)
    {
        $where ='';
        if(isset($listed) && count($listed) > 0){{
            $where .= "AND id not in (".implode(',',$listed).")";

        }}
        $query = "SELECT * FROM order_List where status = 0 $where order by date_created asc";
        $this->query($query);
       $orders = $this->resultSet();
       $data =[];
       foreach ($orders as$order){
        $itemQuery ="SELECT oi.*,concat(ml.code,ml.name) as item from order_items oi join menu_list ml
        ON oi.menu_id = ml.id where oi.order_id =$order->id";
        $this->query($itemQuery);
       $items = $this->resultSet();
       $order->item_arr = $items;
       $data[] =$order;
       }
      return json_encode([
        'status' =>'success',
        'data' => $data
      ]) ;
    }
    public function serveOrder($id){
        $query = "UPDATE order_list SET status = 1 WHERE id =$id";
        $this->query($query);
        if ($this->execute()){
            return json_encode([
                'status' => 'success',
                'msg' =>'order has been served'
            ]);
        }
    }

}