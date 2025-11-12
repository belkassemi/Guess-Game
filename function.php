<?php

    session_start();

class guess {
    public $random_number;
    public $namber_siser;
    public $max_try = 10;
    public function __construct(){
if(!isset($_SESSION['random_number'])){
    $this->random_number = mt_rand(1,100);
    $_SESSION['random_number'] = $this->random_number;
    $_SESSION['counter_try']=0;
    $_SESSION['history'] = [];


}
else{
 $this->random_number = $_SESSION['random_number'];

}
    }

public function reset_game(){
    unset($_SESSION['random_number']);
    unset($_SESSION['counter_try']);
    unset($_SESSION['history']);
}
public function check_guess ($namber_siser){
    if(!empty($namber_siser)){

    
    $_SESSION['counter_try']++;
    $_SESSION['history'][] = $namber_siser;
    $msg = 'N/A';

     $this->namber_siser = $namber_siser;
    if((int)$namber_siser == $_SESSION['random_number']){
        $msg ="your guess is correct number is {$_SESSION['random_number']} | try useing {$_SESSION['counter_try'] }times";
        $this->reset_game();
        return $msg;
    }
    elseif($_SESSION['counter_try'] >= $this->max_try){
        $msg = "The most extreme attempts :$this->max_try";
        $this->reset_game();
        return $msg;
    }
    elseif((int)$namber_siser > $_SESSION['random_number']){
        $msg = 'down :)';
        return $msg;}
    elseif((int)$namber_siser < $_SESSION['random_number']){
        $msg = 'up :)';
        return $msg;
    }
    return $msg;}
    else {
        $msg = 'siser number for guess';
        return $msg;
    }


    



}

}?>