<?php
include '_db.php';
include '_dal_piatto.php';
$rs=new Piatto($pdo);


//recupero tutto dalla get
$piatto = $_GET['piatto'] ?? '';
$prezzo_min = intval($_GET['prezzo_min'] ?? 0); //0 ignoro filtro
$prezzo_max = intval($_GET['prezzo_max'] ?? 0);
$tipo = intval($_GET['tipo'] ?? 0);
$disponibile = $_GET['disponibile'] ?? '';
// $tipobis = $_GET['tipobis'] ?? '';

$rows=$rs->getFiltered($piatto,$disponibile,$prezzo_min,$prezzo_max,$tipo);



?>

<?php
$page_title = 'Ricerca';
include '_template_header.php';
?>
        <form method="get" action="ricerca.php" >
            Piatto: <input type="text" name="piatto" value="<?php echo htmlspecialchars($piatto) ?>" />
            <br/>
            <br/>
            Prezzo: <input type="text" name="prezzo_min"  value="<?= $prezzo_min!= 0 ? $prezzo_min: '' ?>"/> - <input type="text" name="prezzo_max" value="<?= $prezzo_max!= 0 ? $prezzo_max: '' ?>"/>
            <br/>
            <br/>
            tipo bis:
                <select name="tipobis">
                    <option value="0">tutti</option>
                    <option value="1">primi</option>
                    <option value="2">secondi</option>
                </select>
            <br/>
            disponibile: <input type="checkbox" name="disponibile" value="1" />
            <br/>
            <br/>
            <textarea name="chiedi"></textarea>
            <input type="submit" value="Cerca"  />
        </form>
        <hr>
        <div>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Piatto</th>
                    <th>descrizone</th>
                    <th>Prezzo</th>
                    <th>disponibile</th>
                    <th>tipo</th>
                    <th>Allergeni</th>
                </tr>
            <?php
                foreach($rows as $row)
                {
                ?>
                <tr>
                    <td><?php echo $row['id_piatto']?></td> 
                    <td><?= $row['nome_piatto']?></td>
                    <td><?php echo htmlspecialchars($row['descrizione_piatto']??'---'); ?> </td>
                    <td><?= $row['prezzo']?></td>
                    <td><?= $row['non_disponibile'] == 0? "no" : "si" ?></td>
                    <td><?= $row['tipo_piatto']?></td>
                    <td><a href="allergeni.php?id_piatto=<?= $row['id_piatto']?>&nome_piatto=<?= $row['nome_piatto']?>">Vedi allergeni</a></td>
                </tr>
                <?php 
                } 
                ?>
        </table>
        </div>

<?php include '_template_footer.php'; ?>