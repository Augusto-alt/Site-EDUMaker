
<?php

$caminho = __DIR__ . '/.env';

echo "<h2>Diagnóstico EDUMaker</h2>";

echo "Arquivo existe: ";
var_dump(is_file($caminho));

echo "<br>Arquivo legível pelo Apache: ";
var_dump(is_readable($caminho));

echo "<br>Caminho encontrado: ";
var_dump(realpath($caminho));

echo "<hr>";

try {
    require_once __DIR__ . '/vendor/autoload.php';

    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
    $dotenv->load();

    echo "<h3>Arquivo .env carregado!</h3>";

    foreach ([
        'MAIL_USER',
        'MAIL_PASS',
        'MAIL_DESTINO',
        'DB_HOST',
        'IP_HASH_KEY'
    ] as $chave) {
        echo $chave . ': ';
        echo !empty($_ENV[$chave])
            ? 'CONFIGURADA'
            : 'AUSENTE';
        echo "<br>";
    }

} catch (Throwable $e) {
    echo "<h3>Erro ao carregar .env:</h3>";
    echo htmlspecialchars($e->getMessage());
}
