<?php
// conexao.php - configurar e retornar instância PDO
// Ajuste as constantes abaixo conforme seu ambiente XAMPP
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'loja_camisas_db');
define('DB_USER', 'root');
define('DB_PASS', ''); // normalmente vazio no XAMPP
define('DB_CHARSET', 'utf8mb4');

function getPDO(){
    static $pdo = null;
    if ($pdo === null){
        $dsn = "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=".DB_CHARSET;
        $opts = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $opts);
    }
    return $pdo;
}
