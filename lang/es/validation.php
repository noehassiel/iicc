<?php

/*
| Only the messages an admin can hit when uploading photos; every other rule falls back to the framework's text.
*/

return [
    'uploaded' => 'La foto no se pudo subir. Casi siempre es porque pesa demasiado: hazla más pequeña (que pese menos de 8 MB; con 2 MB funciona siempre) y vuelve a intentarlo.',
    'max' => [
        'file' => 'La foto pesa demasiado (el máximo es 8 MB). Hazla más pequeña y vuelve a intentarlo.',
    ],
    'image' => 'El archivo debe ser una foto (JPG, PNG o WebP).',
    'mimes' => 'El archivo debe ser una foto en formato JPG, PNG o WebP.',
];
