<?php
$localEnvPath = dirname(__DIR__) . '/.env';

if (is_file($localEnvPath)) {
    $localEnvironment = parse_ini_file($localEnvPath, false, INI_SCANNER_RAW);

    if ($localEnvironment === false) {
        throw new RuntimeException('Unable to parse the local .env file.');
    }

    foreach (['DB_HOST', 'DB_USER', 'DB_PASS', 'DB_NAME', 'DB_PORT'] as $name) {
        if (getenv($name) === false && array_key_exists($name, $localEnvironment)) {
            putenv($name . '=' . $localEnvironment[$name]);
        }
    }
}

$databaseConfig = [];
foreach (['DB_HOST', 'DB_USER', 'DB_PASS', 'DB_NAME', 'DB_PORT'] as $name) {
    $value = getenv($name);

    if ($value === false) {
        throw new RuntimeException("Missing required database environment variable: {$name}");
    }

    $databaseConfig[$name] = $value;
}

foreach (['DB_HOST', 'DB_USER', 'DB_NAME'] as $name) {
    if ($databaseConfig[$name] === '') {
        throw new RuntimeException("Database environment variable {$name} must not be empty.");
    }
}

$databasePort = filter_var(
    $databaseConfig['DB_PORT'],
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1, 'max_range' => 65535]]
);

if ($databasePort === false) {
    throw new RuntimeException('DB_PORT must be an integer between 1 and 65535.');
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conn = new mysqli(
    $databaseConfig['DB_HOST'],
    $databaseConfig['DB_USER'],
    $databaseConfig['DB_PASS'],
    $databaseConfig['DB_NAME'],
    $databasePort
);
$conn->set_charset('utf8mb4');
