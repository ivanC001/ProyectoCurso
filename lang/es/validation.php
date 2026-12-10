<?php

/*
| Solo las reglas que usan los formularios del curso. Una regla que no esté aquí
| enseña su mensaje en inglés, el que trae Laravel.
|
| Los nombres de los campos llevan su artículo («la contraseña») para que la frase
| concuerde: «Falta la contraseña», «El correo no es válido».
*/

return [

    'boolean' => ':Attribute debe ser sí o no.',
    'confirmed' => 'Las contraseñas no coinciden.',
    'email' => ':Attribute no es válido: revisa que esté bien escrito.',
    'max' => [
        'string' => ':Attribute no puede tener más de :max caracteres.',
    ],
    'min' => [
        'string' => ':Attribute debe tener al menos :min caracteres.',
    ],
    'required' => 'Falta :attribute.',
    'string' => ':Attribute debe ser texto.',
    'unique' => 'Ya hay una cuenta con ese correo.',

    'attributes' => [
        'name' => 'el nombre',
        'email' => 'el correo',
        'password' => 'la contraseña',
        'tiene_acceso' => 'el acceso al curso',
        'es_admin' => 'el permiso de administrador',
    ],

];
