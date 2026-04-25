<?php
// App/Config/Config.php

define('BASE_URL', 'http://localhost/INVENTARIO');

// Usamos el ROOT_PATH que ya existe gracias al index.php
define('APP_PATH', ROOT_PATH . 'App' . DIRECTORY_SEPARATOR);
define('VIEWS_PATH', APP_PATH . 'Views' . DIRECTORY_SEPARATOR);
define('CONTROLLERS_PATH', APP_PATH . 'Controllers' . DIRECTORY_SEPARATOR);
define('MODELS_PATH', APP_PATH . 'Models' . DIRECTORY_SEPARATOR);

date_default_timezone_set('America/Lima');