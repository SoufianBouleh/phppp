<?php
include '_db.php';
include '_dal_piatto.php';



    $id_piatto = intval($_GET['id_piatto'] ?? 0);
        $rs=new Piatto($pdo);
        $row=$rs->get($id_piatto);
   
    $pdo = null;

?>

<?php
$page_title = 'Modifica Piatto';
include '_template_header.php';
?>
    <form method="GET" action="piatti_action.php">
        <input type="hidden" name="action" value="update" />
        <input type="hidden" name="id" value="<?= $row['id_piatto'] ?>" />
        <label>
            Nome:<br>
            <input type="text" name="nome" value="<?= $row['nome_piatto'] ?>">
        </label>
        <label>
            Descrizione:<br>
             <textarea name="descrizione"><?=$row['descrizione'] ?? ''?></textarea>
        </label>
        <label>
            Prezzo:<br>
            <input type="text" name="prezzo" value="<?= $row['prezzo'] ?>">
        </label>

       <label>
            Disponibile:<br>
            <select name="non_disponibile" >
                <option value="1"<?= $row['non_disponibile'] == 1 ? 'selected': ''?> >Si</option>
                <option value="0" <?= $row['non_disponibile'] == 0 ? 'selected': ''?> >No</option>
            </select>
        </label>
        <label>
            Tipo piatto:<br>
            <select name="id_tipo_piatto">
                <option value="0" <?= $row['id_tipo_piatto'] == 0 ? 'selected' : '' ?>>N/S</option>
                <option value="1" <?= $row['id_tipo_piatto'] == 1 ? 'selected' : '' ?>>Primi</option>
                <option value="2" <?= $row['id_tipo_piatto'] == 2 ? 'selected' : '' ?>>Secondi</option>
                <option value="3" <?= $row['id_tipo_piatto'] == 3 ? 'selected' : '' ?>>Dolci</option>
                <option value="4" <?= $row['id_tipo_piatto'] == 4 ? 'selected' : '' ?>>Bevande</option>
            </select>
        </label>
        <input type="submit" value="Invio">
    </form>
<?php include '_template_footer.php'; ?>