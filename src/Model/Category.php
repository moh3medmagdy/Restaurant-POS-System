<?php

namespace Aslam\Test\model;

use Aslam\Test\public\Model;

class Category extends Model{

    
    protected $tableName = 'category_list';

        public function getAllCategories(){
        $query="SELECT * FROM $this->tableName WHERE status=1 AND delete_flag=0 order by name ASC";
        $this->query($query);
        return $this->resultSet();
    }
}