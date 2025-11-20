<?php
$page_title = 'Importa Piatti';
include '_template_header.php';
if(isset($_POST['exec']))
{
    var_dump($_FILES);
}

?>

<form  method="post" action="piatti_import_act.php" enctype="multipart/form-data"><!--post su  se stesso-->

    <label>
        File:<br>
        <input type="file" name="file_to_import" placeholder="file">
    </label>

    <input type="submit" name ="exec" value="Invio">
</form>

<?php include '_template_footer.php' ?> 