<?php

class car{

public $carName = 'Car, hello from blueprint';
    function goForward($carName ='Car'){
        echo "The $this->carName is moving forward.<br>";
    }
      function goBackward($carName ='Car'){
        echo "The $this->carName is moving backward.<br>";
    }
}

$tesla = new car();
// $tesla->goForward('Telsa13');
// $tesla->goBackward('31Telsa13');
$tesla->carName ='Telsa Model X';
$tesla->goForward();
$tesla->goBackward();



$toyota = new car();
// $toyota->carName ='Toyota Y';
$toyota->goForward();
$toyota->goBackward();


class superCar extends car{
    function aiSpeach(){
        echo "Hello, I am supercar with AI features. <br>";
    }
}

$lambo = new superCar();
$lambo->carName = 'Lamborghini';
$lambo->goForward();