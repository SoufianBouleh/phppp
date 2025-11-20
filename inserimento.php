<?php

?>
<?php
$page_title = 'Inserimento';
include '_template_header.php';
?>

<form method="GET" action="piatti_action.php">
        <input type="hidden" name="action" value="insert" />
        <label>
            Nome:<br>
            <input type="text" name="nome" placeholder="Spaghetti">
        </label>
        <label>
            Descrizione:<br>
            <input type="text" name="descrizione" placeholder="Con pomodoro">
        </label>
        <label>
            Prezzo:<br>
            <input type="text" name="prezzo" placeholder="5.00">
        </label>
        <label>
            Disponibile:<br>
            <select name="non_disponibile">
                <option value="1">Si</option>
                <option value="0">No</option>
            </select>
        </label>
        <label>
            Tipo piatto:<br>
            <select name="id_tipo_piatto">
                <option value="1">Primi</option>
                <option value="2">Secondi</option>
                <option value="3">Dolci</option>
                <option value="4">Bevande</option>
            </select>
        </label>
        <input type="submit" value="Invio">
    </form>

<?php include'_template_footer.php' ?>