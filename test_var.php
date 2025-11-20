<?php
$id_test=[];
$id_test[]="ciao";
$id_test[]="11b";
$id_test[]="11";
$id_test[]="012";
$id_test[]="12,5";
$id_test[]="12.5";


header('Content-Type:','text/plain');

foreach($id_test as $id)
{
 if(!filter_var($id,FILTER_VALIDATE_INT))
 {
    echo 'KO: ' .  $id . ' is not an int' . PHP_EOL;
 }
 else{
     echo 'KO: ' .  $id . ' is an int' . PHP_EOL;
 }

 if(!filter_var($id,FILTER_VALIDATE_FLOAT))
 {
    echo 'KO: ' .  $id . ' is not a float' . PHP_EOL;
 }
 else{
     echo 'KO: ' .  $id . ' is an float' . PHP_EOL;
 }

 if(!filter_var($id,FILTER_VALIDATE_FLOAT,array('options' => array('decimal' => ','))))
 {
    echo 'KO: ' .  $id . ' is not a float con la virgola' . PHP_EOL;
 }
 else{
     echo 'KO: ' .  $id . ' is an float con la virgola' . PHP_EOL;
 }


 echo PHP_EOL . PHP_EOL;
}