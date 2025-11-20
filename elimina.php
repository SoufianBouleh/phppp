<?php
include '_db.php';
include '_dal_piatto.php';
include '_dal_allergene.php';


$id_piatto=$_GET['id_piatto'];
$rec= new Piatto($pdo);
$rows=$rec->delete($id_piatto);

?>
<a href="piatti.php">lista</a>