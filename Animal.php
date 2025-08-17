<?php 

abstract class Animal{

    public $nome;
    public $peso;
    public $idade;
    public $cor;


    public function __construct($_nome,$_peso,$_cor){
        $this->nome = $_nome;
        $this->peso = $_peso;
        $this->cor = $_cor; 
        echo $this->nome ." tem " . $this->peso . " e tem a cor " . $this->cor . " <br> ";
    }
    public function come($_comida){
        echo $this->nome . " ta comendo " . $_comida;
    }
    public function dorme($lugar){
        echo $this->nome . " ta dormindo ". $lugar;
    }
    public function briga(){

    }
    public function corre(){
        
    }
}