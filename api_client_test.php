<?php
$url="http://localhost/sagra-new/api.php?class=piatto&action=get&id=20"; //puoi farlo con altri url

$res=file_get_contents($url); // legge da file o da curl SOLO Get   

$obj=json_decode($res,true);

header('Content-Type: text/plain');
var_dump($obj);

//TO DO .post,ovvero curl_init,curl_setport,curl_exac,curl_close

