<?php
include '_db.php';
include '_dal_piatto.php';
include '_dal_allergene.php';
include 'validation.php';


$rec = new Piatto($pdo);

$action = $_GET['action'] ?? '';


if ($action === 'insert') {

    $params = validate_params(
        $_GET,
        [
            'prezzo' => 'float|required|positive',
            'nome' => 'string|required',
            'tipo' => 'int',
            'descrizione' => 'string'
        ],
        $errors
    );

   /* $nome_ori = $_GET['nome'];
    $nome = filter_var($nome_ori, FILTER_SANITIZE_FULL_SPECIAL_CHARS);


    $descrizione_ori = $_GET['descrizione'] ?? '';
    $descrizione = filter_var($descrizione_ori, FILTER_SANITIZE_FULL_SPECIAL_CHARS);


    $prezzo_ori = floatval($_GET['prezzo']);
    $prezzo = filter_var($prezzo_ori, FILTER_SANITIZE_NUMBER_FLOAT);



    $tipo_ori = intval($_GET['id_tipo_piatto'] ?? 0);
    $tipo = filter_var($tipo_ori, FILTER_SANITIZE_NUMBER_INT);

    $disponibile = $_GET['non_disponibile'] ?? '';

    $errors = [];
    if ($nome != $nome_ori)
        $errors[] = 'nome: ...';
    if ($prezzo != $prezzo_ori)
        $errors[] = 'prezzo: ...';
    if ($tipo != $tipo_ori)
        $errors[] = 'tipo: ...';
    if ($descrizione != $descrizione_ori)
        $errors[] = 'descrizione: ...';*/


    #var_dump($params);
    var_dump($errors);
    die();
    if(count($errors)>0)
    {
        $message='ERRORI:<br /> ' . implode('<br />', $erros);
    }
    else
    {
        extract($params);//['nome'] => ..., 'prezzo'=>] diventano
        $row = $rec->add($nome, $descrizione, $prezzo, $disponibile, $tipo);
    }
} else if ($action === 'update') {

    $id = intval($_GET['id'] ?? 0);
    $nome = $_GET['nome'] ?? '';
    $descrizione = $_GET['descrizione'] ?? '';
    $prezzo = floatval($_GET['prezzo']);
    $disponibile = $_GET['non_disponibile'];
    $id_tipo_piatto = intval($_GET['id_tipo_piatto'] ?? 0);

    if ($id_tipo_piatto == 0) $id_tipo_piatto = null;

    $row = $rec->update($id, $nome, $descrizione, $prezzo, $disponibile, $id_tipo_piatto);
} else if ($action === 'delete') {
    $id = intval($_GET['id'] ?? 0);
    $row = $rec->delete($id);
}


$pdo = null;
header('Location: http://localhost/sagra-new/piatti.php');
exit;
