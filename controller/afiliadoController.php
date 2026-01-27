<?php

require_once "../config/conexion.php";
require_once "../models/AfiliadoModel.php";

ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: no-referrer');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

$afiliado = new AfiliadoModel();
$op = isset($_GET["op"]) ? $_GET["op"] : null;
$method = isset($_SERVER['REQUEST_METHOD']) ? strtoupper($_SERVER['REQUEST_METHOD']) : 'GET';

function get_client_ip(): string
{
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $parts = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        return trim($parts[0]);
    }
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    }
    return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
}

function enforce_same_origin(): void
{
    if (empty($_SERVER['HTTP_ORIGIN']) || empty($_SERVER['HTTP_HOST'])) {
        return;
    }
    $originHost = parse_url($_SERVER['HTTP_ORIGIN'], PHP_URL_HOST);
    if ($originHost && strtolower($originHost) !== strtolower($_SERVER['HTTP_HOST'])) {
        json_error("Origen no permitido.", 403);
    }
}

function rate_limit(string $bucket, int $limit = 30, int $windowSeconds = 60): void
{
    $dir = sys_get_temp_dir();
    $file = $dir . DIRECTORY_SEPARATOR . 'afiliado_rl_' . sha1($bucket) . '.json';
    $now = time();
    $data = ['start' => $now, 'count' => 0];

    if (is_readable($file)) {
        $raw = file_get_contents($file);
        $decoded = json_decode($raw ?: '', true);
        if (is_array($decoded) && isset($decoded['start'], $decoded['count'])) {
            $data = $decoded;
        }
    }

    if ($now - (int) $data['start'] >= $windowSeconds) {
        $data = ['start' => $now, 'count' => 0];
    }

    $data['count'] = (int) $data['count'] + 1;
    file_put_contents($file, json_encode($data), LOCK_EX);

    if ($data['count'] > $limit) {
        json_error("Demasiadas solicitudes. Intenta más tarde.", 429);
    }
}

function json_error(string $message, int $code = 400): void
{
    http_response_code($code);
    echo json_encode(["status" => "error", "message" => $message]);
    exit;
}

function json_ok(array $data): void
{
    echo json_encode(["status" => "ok", "data" => $data]);
    exit;
}

function validate_search_value($value): string
{
    $value = is_string($value) ? trim($value) : (string) $value;
    if ($value === '' || !preg_match('/^\d{3,20}$/', $value)) {
        json_error("Debes ingresar un número válido.");
    }
    return $value;
}

try {
    enforce_same_origin();
    $ip = get_client_ip();
    rate_limit($ip . ':' . $op, 30, 60);
    error_log("Consulta afiliado op={$op} ip={$ip}");

    switch ($op) {
        case 'detalleAfiliado':
            if ($method !== 'POST') {
                json_error("Método no permitido.", 405);
            }
            $matricula = isset($_POST["matricula"]) ? $_POST["matricula"] : '';
            $matricula = validate_search_value($matricula);
            $datos = $afiliado->get_afiliado_matricula($matricula);

            if (is_array($datos) && count($datos) > 0) {
                $row = $datos[0];
                $output = [
                    "nombre" => $row["nombre"],
                    "nit" => $row["nit"],
                    "matricula" => $row["matricula"],
                    "estado_afiliacion" => $row["estado_afiliacion"],
                ];
                json_ok($output);
            }
            json_error("No se encontró afiliación vigente.", 404);
            break;

        case 'consultafiliado':
            if ($method !== 'POST') {
                json_error("Método no permitido.", 405);
            }
            $valorBusqueda = isset($_POST["searchmatafiliado"]) ? $_POST["searchmatafiliado"] : '';
            $valorBusqueda = validate_search_value($valorBusqueda);
            $datos = $afiliado->get_afiliado_matricula($valorBusqueda);

            if (is_array($datos) && count($datos) > 0) {
                $row = $datos[0];

                $baseUrl = get_env_value('AFILIADO_QR_BASE_URL', 'https://xelda.cccasanare.co/view/afiliados_cre/');
                $paramName = "MAT";
                $url = $baseUrl . "?" . http_build_query([$paramName => $row["matricula"]]);

                $output = [
                    "nombre" => $row["nombre"],
                    "nit" => $row["nit"],
                    "matricula" => $row["matricula"],
                    "estado_afiliacion" => $row["estado_afiliacion"],
                    "correo" => $row["correo"],
                    "tipo_organizacion" => $row["tipo_organizacion"],
                    "url" => $url,
                ];
                json_ok($output);
            }
            json_error("No se encontró afiliación vigente.", 404);
            break;

        default:
            json_error("Operación no válida.", 400);
    }
} catch (Exception $e) {
    error_log("Error controlador afiliado: " . $e->getMessage());
    json_error("Ocurrió un error inesperado.", 500);
}
