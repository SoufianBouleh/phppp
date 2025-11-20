<?php
include '_db.php';
include '_dal_piatto.php';
include '_dal_allergene.php';

$rec = new Piatto($pdo);
$rows = $rec->getAll();

/*$sql = 'SELECT * FROM piatti ORDER BY nome_piatto';
$stmt = $pdo->query($sql);   //query parameter less
// $stmt = $pdo->prepare($sql);
// $stmt->execute(eventuli parametri);

$rows = $stmt->fetchAll();
    
/*
//output csv
header('Content-type: text/csv');
foreach($rows as $row)
{
    echo $row['id_piatto'] . ';' . $row['nome_piatto'] . "\n";
}
*/
$pdo = null; //rilascio connessione
?>

<?php
$page_title = 'Elenco Piatti';
include '_template_header.php';
?>

<a href="file_convert.php">Scarica piatti csv</a>
<table>
    <tr>
        <th>ID</th>
        <th>Piatto</th>
        <th>descrizone</th>
        <th>Prezzo</th>
        <th>Allergeni</th>
        <th>Modifica</th>
        <th>Elimina</th>
        <th>Carica</th>
        <th>Immagini</th>
    </tr>
    <?php
    foreach ($rows as $row) {
    ?>
        <tr>
            <td><?php echo $row['id_piatto'] ?></td>
            <td><?= $row['nome_piatto'] ?></td>
            <td><?php echo htmlspecialchars($row['descrizione'] ?? '---'); ?> </td>
            <td><?= $row['prezzo'] ?></td>
            <td><a href="allergeni.php?id_piatto=<?= $row['id_piatto'] ?>&nome_piatto=<?= $row['nome_piatto'] ?>">Vedi
                    allergeni</a></td>
            <td><a href="modifica.php?id_piatto=<?= $row['id_piatto'] ?>">modifica</a></td>
            <td><a href="elimina.php?id_piatto=<?= $row['id_piatto'] ?>">elimina</a></td>
            <td><a href="carica_foto.php?id_piatto=<?= $row['id_piatto'] ?>">carica</a></td>
            <!-- <td><img src="images/<?= $row['prezzo'] ?>.jpg" width="80px" height="80px"></td> -->
            <td>
                <?php if (file_exists("images/{$row['id_piatto']}_t.jpg")) { ?>

                    <a href="images/<?= $row['id_piatto'] ?>.jpg">

                        <img src="images/<?= $row['id_piatto'] ?>_t.jpg" />

                    </a>
                <?php } else { ?>
                    ----
                <?php } ?>
            </td> 
        </tr>
    <?php
    }
    ?>
</table>
<BR>
<H2 style="text-align:center">ELIMINA UN PIATTO:</H2>
<form method="GET" action="piatti_action.php">
    <input type="hidden" name="action" value="delete" />
    <label>
        id:<br>
        <input type="text" name="id" placeholder="10">
    </label>
    <input type="submit" value="Invio">
</form>

<?php include '_template_footer.php'; ?>