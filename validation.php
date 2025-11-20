<?php

/*    $params = validate_params(
        $_GET|$_POST | $_REQUEST
        [

            'nome' => 'string|required',
            'prezzo' => 'float|required|positive',
            'tipo' => 'int',
            'descrizione' => 'string'
        ],
        $errors
    );*/
function validate_params($in_params, $fields, &$errors) // deve rerstituire l'arrray dei prams sanitificati e gli errori
{
    $out_params = [];
    $errors = [];

    foreach ($fields as $field_name => $field_rules) {
        $rules = explode('|', $field_rules); // [0] tipo ... altro

        if ($rules[0] == 'string') {
            $value_ori = $in_params[$field_name] ?? '';
            $value = trim($value_ori);
            $value = filter_var(strip_tags($value), FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            if ($value != $value_ori)
                $errors[] = $field_name . ' filter';



            /*if(in_array('required',$rules));*/
            if (($rules[1] ?? '') == 'required') //
                if ($value == 'required')
                    $errors[] = $field_name . ' reuired';
        } elseif ($rules[0] == 'int') {

            $value_ori = $in_params[$field_name] ?? '';
            $value = trim($value_ori);
            $value = filter_var(strip_tags($value), FILTER_SANITIZE_NUMBER_INT);
            if ($value != $value_ori)
                $errors[] = $field_name . ' filter';

}
            elseif ($rules[0] == 'float') {

                $value_ori = $in_params[$field_name] ?? '';
                $value = trim($value_ori);
                $value = filter_var($value_ori, FILTER_SANITIZE_NUMBER_FLOAT ,FILTER_FLAG_ALLOW_FRACTION);
                if ($value != $value_ori)
                    $errors[] = $field_name . ' non è float';
            } else {
                $value = null;
                $errors[] = $field_name . ' cleared';
            }

            $out_params[$field_name] = $value;
        
        return $out_params;
    }
}
