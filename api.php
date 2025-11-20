<?php
include "_db.php";
include "_dal_piatto.php";
include "_dal_tipo_piatto.php";
include "_dal_allergene.php";


$rs_p= new Piatto($pdo);
$rs_tp = new Tipo_Piatto($pdo);
$rs_a = new Allergene($pdo);

//api.php?class=piatto&action=getall&id=20   => jason piatto 20
//$_REQUEST ,$_GET,$_POST  

//api.php?class=Piatto&action=get&id=20 => jason piatto 3  
$params =$_REQUEST;
$result=null;
if($params['class']=='piatto')
{
    if($params['action']=='get')
        $result=$rs_p->get($params['id']??'');
    elseif($params['action']=='getall')
        $result=$rs_p->getAll();
     elseif($params['action']=='add')
        $result=$rs_p->add($params['nome'],$params['descrizione'],$params['prezzo'],$params['tipo'],$params['non_disponibile']);
}

$json_result=json_encode($result);
header('Content-Type: application/json');
echo $json_result;

//non chiudo il php  ?__>