<?php
include '_db.php';
include '_dal_piatto.php';
include '_dal_allergene.php';

$rec = new Piatto($pdo);
$rows = $rec->getAll();

//output csv
header('Content-type: text/csv');
header('Content-disposition: attachment;filename="piatti.csv"');

// $headers=array_keys($rows[0]);
// echo implode(';',$headers) . PHP_EOL;


// foreach($rows as $row)
// {
//     echo implode(';',$rows) . PHP_EOL;
// }


$output=fopen('php://output', 'w');
fputcsv($output,array_keys($rows[0]));
 foreach($rows as $row)
{
 fputcsv($output,$row);

}

fclose($output);
$pdo=null;
