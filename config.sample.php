<?php
// Copia este archivo como config.php EN EL SERVIDOR y completa tus datos.
// config.php no se sube a GitHub (está en .gitignore): las claves las pones tú.
return [
    'db_driver' => 'mysql',            // mysql
    'db_host'   => 'localhost',
    'db_name'   => '',
    'db_user'   => '',
    'db_pass'   => '',
    'app_key'   => '',                 // texto largo y aleatorio (40+ caracteres). Cifra las claves de pago guardadas.
    'setup_key' => '',                 // clave temporal para crear el admin en /setup.php
    'base_url'  => 'https://TU-DOMINIO', // sin barra final
    'timezone'  => 'America/Argentina/Buenos_Aires',
];
