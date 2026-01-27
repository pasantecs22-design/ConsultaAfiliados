<?php

function load_env_file(string $path): void
{
    if (!is_readable($path)) {
        return;
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || strpos($line, '#') === 0) {
            continue;
        }
        $parts = explode('=', $line, 2);
        if (count($parts) !== 2) {
            continue;
        }
        $key = trim($parts[0]);
        $value = trim($parts[1]);
        $value = trim($value, "\"'");
        if ($key === '') {
            continue;
        }
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
        putenv($key . "=" . $value);
    }
}

load_env_file(dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env');

function get_env_value(string $key, ?string $default = null): ?string
{
    if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
        return $_ENV[$key];
    }
    if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
        return $_SERVER[$key];
    }
    $value = getenv($key);
    if ($value !== false && $value !== '') {
        return $value;
    }
    return $default;
}

class Conectar
{
    protected $dbh;
    protected $rutabase = "/consultafiliados/";

    protected function conexion()
    {
        $host = get_env_value('DB_HOST', '127.0.0.1');
        $name = get_env_value('DB_NAME', 'db_helpdesk');
        $user = get_env_value('DB_USER');
        $pass = get_env_value('DB_PASS');

        if ($user === null || $pass === null) {
            error_log("DB_USER/DB_PASS no configurados.");
            throw new RuntimeException("Configuración de base de datos incompleta.");
        }

        $dsn = "mysql:host={$host};dbname={$name};charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            $conectar = $this->dbh = new PDO($dsn, $user, $pass, $options);
            return $conectar;
        } catch (Exception $e) {
            error_log("Error BD: " . $e->getMessage());
            throw new RuntimeException("Error al conectar con la base de datos.");
        }
    }

    public function set_names()
    {
        return $this->dbh->query("SET NAMES 'utf8mb4'");
    }

    public static function ruta()
    {
        return "/consultafiliados/";
    }
}

class Conectar_Api_Sii
{
    protected $dbh;
    protected $rutabase = "/consultafiliados/";

    protected function conexion()
    {
        $host = get_env_value('DB_API_HOST', '127.0.0.1');
        $name = get_env_value('DB_API_NAME', 'db_api_sii');
        $user = get_env_value('DB_API_USER');
        $pass = get_env_value('DB_API_PASS');

        if ($user === null || $pass === null) {
            error_log("DB_API_USER/DB_API_PASS no configurados.");
            throw new RuntimeException("Configuración de base de datos incompleta.");
        }

        $dsn = "mysql:host={$host};dbname={$name};charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            $conectar = $this->dbh = new PDO($dsn, $user, $pass, $options);
            return $conectar;
        } catch (Exception $e) {
            error_log("Error BD: " . $e->getMessage());
            throw new RuntimeException("Error al conectar con la base de datos.");
        }
    }

    public function set_names()
    {
        return $this->dbh->query("SET NAMES 'utf8mb4'");
    }

    public static function ruta()
    {
        return "/consultafiliados/";
    }
}
