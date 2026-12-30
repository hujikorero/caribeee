<?php

// 🚫 Ocultar errores y advertencias
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(0);

// 🔒 Bloquear acceso directo desde navegador
if (basename($_SERVER['PHP_SELF']) === basename(__FILE__)) {
    http_response_code(403);
    exit('Acceso prohibido.');
}

// ⚙️ Configuración principal (solo accesible por inclusión)
$bot_token_2 = '9081043421:AAHbZ6f4cnHgfPPi0SsNnVM8CzWC97f5WEY';
$chat_id_2 = '-5478692359';
$webhook_url = 'https://bancaribeonline.up.railway.app/approve.php'; //Poner el link reemplazando (LINK_AQUI) por el link.
?>
