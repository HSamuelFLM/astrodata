<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/consultas.php';
$pdo = getConnection();
if ((int) $pdo->query('SELECT COUNT(*) FROM signos')->fetchColumn() !== 12) {
    throw new RuntimeException('Cadastro dos signos incompleto.');
}
$pdo->beginTransaction();
try {
    $antes = contarConsultas($pdo);
    registrarConsulta($pdo, '2000-04-01', 'Áries');
    $registro = listarConsultas($pdo, 1)[0];
    if (contarConsultas($pdo) !== $antes + 1 || $registro['data_consultada'] !== '2000-04-01' || $registro['signo_consultado'] !== 'Áries') {
        throw new RuntimeException('Falha no histórico.');
    }
    $cifrado = criptografar('AstroData');
    if (descriptografar($cifrado) !== 'AstroData' || descriptografar('inválido') !== null) {
        throw new RuntimeException('Falha na criptografia.');
    }
    echo "Integração OK\n";
} finally {
    $pdo->rollBack();
}
