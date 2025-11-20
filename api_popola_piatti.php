<?php
//leggere i piatti fa piatti.txt, uno per linea solo nome piatto
// decrizione generale testo a caso(cercare come fare, es array stringhe e etrarne random quante e quali)
//prezzo random fra 0.0.1 e 9.99
//tipo random 1-3

//versione 0:chiamare  DAL direttamente

//versione 1: chiamare API JSON

//VO
include '_db.php';
include '_dal_piatto.php';
include '_dal_allergene.php';

$rs = new Piatto($pdo);
$p_txt = file_get_contents("piatti.txt");
var_dump($p_txt);
$p = explode("\r\n", $p_txt); //estarre array
var_dump($p);

$parole = explode("\r\n", file_get_contents("parole.txt")); //estarre array

foreach ($p as $po) {
    $prezzo = rand(1, 999) / 100;
    $tipo = rand(1, 3);
    echo $po . "\t" . $prezzo . "\t" . $tipo . "\n";

    $np = rand(5, 10);
    $descr = '';
    for ($i = 0; $i <= $np; $i++) {
        $descr = $descr . ' ' . $parole[rand(0, count($parole) - 1)];
    }
    $descr = trim($descr);
    echo $descr . PHP_EOL;
    //$rs->add($po, $descr, $prezzo,0, $tipo);

    $url = "http://localhost/sagra-new/api.php?class=piatto&action=add";
    $url = $url . "&nome=" . urlencode($po);
    $url = $url . "&descrizione=" . urlencode($descr);
    $url = $url . "&prezzo=" . urlencode($prezzo);
    $url = $url . "&tipo=" . urlencode($tipo);
    $res = file_get_contents($url);
}
// var_dump($_SERVER);
