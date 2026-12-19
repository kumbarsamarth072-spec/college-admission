<?php
function db(): PDO {
    static $pdo;
    if ($pdo instanceof PDO) return $pdo;
    $production = getenv('APP_ENV') === 'production';
    $local = !$production && is_file(__DIR__.'/config.local.php') ? require __DIR__.'/config.local.php' : [];
    $get = function($key,$default='') use ($local,$production) {
        $value = getenv($key);
        if ($value !== false) return $value;
        if (isset($local[$key])) return $local[$key];
        if ($production) throw new RuntimeException('Database environment is incomplete.');
        return $default;
    };
    $host=$get('DB_HOST','127.0.0.1'); $port=$get('DB_PORT','3306');
    $name=$get('DB_NAME','college_admission'); $user=$get('DB_USER','root'); $pass=$get('DB_PASS','');
    if (!preg_match('/^[a-zA-Z0-9_.:-]+$/D',$host) || !ctype_digit((string)$port) ||
        !preg_match('/^[a-zA-Z0-9_]+$/D',$name)) throw new RuntimeException('Invalid database configuration.');
    $options=[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false];
    $ca=getenv('DB_SSL_CA') ?: ($local['DB_SSL_CA']??'');
    if ($ca) { $options[PDO::MYSQL_ATTR_SSL_CA]=$ca; $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT]=true; }
    if ($production && !$ca) throw new RuntimeException('Cloud database TLS CA is required.');
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4",$user,$pass,$options);
    return $pdo;
}
