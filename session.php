<?php

session_set_cookie_params([
    'lifetime' => 0, // cookie dies when browser closes
    'path' => '/', // cookie available within the entire domain / available for entire website 
    'secure' => true, // cookie can be sent only over https
    'httponly' => true, // cookie cannot be accessed by JavaScript / Js cannot read your cookie
    'samesite' => 'strict' // cookie sent only for same-site requests / another site cannot send requests
]);

session_start();
?>
