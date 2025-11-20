<?php
include '_db.php';
include '_dal_piatto.php';
include '_dal_allergene.php';

$id_piatto = intval($_GET['id_piatto'] ?? 0);
$nome_piatto =$_GET['nome_piatto'] ?? '';

$rec= new Piatto($pdo);
$row_piatto=$rec->get($id_piatto);


$rs_a=new Allergene($pdo);
$rows=$rs_a->getAllByPiatto($id_piatto);




?>

<?php
$page_title = 'Allergeni';
include '_template_header.php';
?>
        <h1><?= $nome_piatto?></h1>
        <table>
                <tr>
                    <th>ID</th>
                    <th>allergene</th>
                </tr>
            <?php
                foreach($rows as $row)
                {
                ?>
                <tr>
                    <td><?php echo $row['id_allergeni']?></td> 
                    <td><?= $row['nome']?></td>
                </tr>
                <?php 
                } 
                ?>
        </table>

<?php include '_template_footer.php'; ?>