<?php
$page_title = 'Importa Piatti';
include '_template_header.php';
$uploadOk;
$id_piatto = intval($_REQUEST['id_piatto'] ?? 0);
if (isset($_POST['exec'])) {

    var_dump($_FILES);
    $upload_file = $_FILES['file_to_import'];
    if ($upload_file["type"] == "image/jpeg") {
        $dest_file_name = 'images/' . $id_piatto . '.jpg';
        move_uploaded_file($_FILES["file_to_import"]["tmp_name"], $dest_file_name);

       // create thumbnail <id>_t.jpg  // es 123_t.jpg

         $dest_file_name_t='images/' . $id_piatto . '_t.jpg';
         list($width,$height) = getimagesize($dest_file_name);

         $img_src=imagecreatefromjpeg($dest_file_name);

        $img_temp_dst=imagecreatetruecolor(80,80);//thumbnail size

        imagecopyresampled($img_temp_dst,$img_src,0,0,0,0,80,80,$width,$height);
        imagejpeg($img_temp_dst,$dest_file_name_t,90);
        imagedestroy($img_src);
        imagedestroy($img_temp_dst);
        $uploadOk = 'ok';
    }
    else
    $uploadOk=' not an image';
}

?>
<h1>v1 </h1>
<form method="post" action="carica_foto.php?id_piatto=<?=$id_piatto ?>" enctype="multipart/form-data">

    <label>
        File:<br>
        <input type="file" name="file_to_import" placeholder="file">
    </label>

    <input type="submit" name="exec" value="Invio">
</form>
<hr><br><br>
<h1>v2</h1>
<form method="post" action="carica_foto.php" enctype="multipart/form-data">

    <input type="hidden" name="id_piatto" value="<?= $id_piatto ?>">
    <label>
        File:<br>
        <input type="file" name="file_to_import" placeholder="file">
    </label>

    <input type="submit" name="exec" value="Invio">
</form>
<br><br>

<?php include '_template_footer.php' ?>