<?php
include '_template_header.php';

include "_db.php";
include "_dal_piatto.php";
include "_dal_tipo_piatto.php";
include "_dal_allergene.php";

$rs_P = new Piatto($pdo);
$rs_TP = new Tipo_Piatto($pdo);
$rs_A = new Allergene($pdo);

$types = $rs_TP->getAll();

?>
<h1>Menù</h1>

<?php foreach ($types as $type) { ?>
    <hr>
    <h2> <?= htmlspecialchars($type['tipo_piatto']) ?></h2>
    <?php
    $rows = $rs_P->getAllbyTipologia($type['id_tipo_piatto']);
    ?>
    <table>
        <tr>
            <th>Piatto</th>
            <th>Descrizione</th>
            <th>Prezzo</th>
            <th>Allergeni</th>
        </tr>

        <?php foreach ($rows as $row) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row["nome_piatto"]); ?></td>
                <td><?php echo htmlspecialchars($row["descrizione_piatto"] ?? "---"); ?></td>
                <td><?= $row["prezzo"]; ?></td>
                <td>
                    <?php
                    $rows_A = $rs_A->getAllByPiatto($row['id_piatto']);
                    $arr_a = array_column($rows_A, 'nome');
                    echo implode(', ', $arr_a);
                    ?>
                </td>
            </tr>
        <?php } ?>
    </table>
<?php } ?>
<?php
include '_template_footer.php';
?>