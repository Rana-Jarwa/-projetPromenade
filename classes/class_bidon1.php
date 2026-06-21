<?php

class Bidon1{

    private $id;
    private $test1;
    private $test2;
     

    public function __set($name, $value){}

    public function getId(){
        return $this->id;
    }
    public function getTest1(){
        return $this->test1;
    }
    public function getTest2(){
        return $this->test2;
    }
     
}



 
 
?>