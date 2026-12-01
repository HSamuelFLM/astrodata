<?php
/** Renderização compartilhada de erros, sem exibir caminhos internos ou exceções. */
$errors = [
    400 => ['Solicitação inválida', 'Não conseguimos interpretar essa solicitação.', 'Revise o endereço ou volte para a página inicial.', '✦'],
    401 => ['Autenticação necessária', 'Esta área exige autenticação.', 'Entre com suas credenciais para continuar.', '✧'],
    403 => ['Acesso não permitido', 'Esta região do universo é restrita.', 'Você não tem permissão para acessar esse conteúdo.', '✧'],
    404 => ['Página não encontrada', 'Parece que essa estrela saiu do mapa.', 'Confira o endereço ou retorne à página inicial.', '✦'],
    405 => ['Método não permitido', 'Essa ação não está disponível por aqui.', 'Volte e tente a operação pelo formulário do site.', '✧'],
    429 => ['Muitas solicitações', 'Foram feitas muitas tentativas em pouco tempo.', 'Aguarde um momento antes de tentar novamente.', '✧'],
    500 => ['Erro interno', 'Houve uma turbulência inesperada no sistema.', 'Tente novamente mais tarde.', '✦'],
    503 => ['Serviço indisponível', 'Estamos temporariamente fora de órbita.', 'Tente novamente em alguns instantes.', '✦'],
];
$statusCode = isset($statusCode) && is_int($statusCode) && isset($errors[$statusCode]) ? $statusCode : 500;
http_response_code($statusCode);
header('Cache-Control: no-store, max-age=0');
header('X-Content-Type-Options: nosniff');
header('X-Robots-Tag: noindex, nofollow');
[$heading, $summary, $detail, $symbol] = $errors[$statusCode];
$pageTitle = $statusCode . ' — ' . $heading;
$bodyClass = 'page-error';
// ErrorDocument preserva a URL original: usar o diretório da rota PHP, não URL relativa.
$assetPrefix = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/') . '/';
if (str_ends_with($assetPrefix, '/admin/')) {
    $assetPrefix = substr($assetPrefix, 0, -6);
}
require __DIR__ . '/header.php';
?>
<main class="error-wrapper">
    <div class="stars-bg stars-dark" aria-hidden="true"></div>
    <div class="container error-container">
        <div class="row justify-content-center align-items-center min-vh-100 py-5">
            <div class="col-12 col-md-10 col-lg-8 col-xl-7">
                <section class="card error-card shadow-lg border-0 fade-in" aria-labelledby="error-heading">
                    <div class="card-body text-center p-4 p-md-5">
                        <div class="error-orbit mx-auto mb-4" aria-hidden="true"><span><?= $symbol ?></span></div>
                        <p class="error-eyebrow mb-2">ASTRODATA · SINAL PERDIDO</p>
                        <p class="error-code mb-0" aria-label="Erro <?= $statusCode ?>"><?= $statusCode ?></p>
                        <h1 class="error-heading" id="error-heading"><?= htmlspecialchars($heading, ENT_QUOTES, 'UTF-8') ?></h1>
                        <p class="error-summary mb-2"><?= htmlspecialchars($summary, ENT_QUOTES, 'UTF-8') ?></p>
                        <p class="error-detail mb-4"><?= htmlspecialchars($detail, ENT_QUOTES, 'UTF-8') ?></p>
                        <a class="btn btn-discover btn-lg" href="<?= htmlspecialchars($assetPrefix, ENT_QUOTES, 'UTF-8') ?>index.php">Voltar ao início</a>
                    </div>
                </section>
                <p class="error-footnote text-center mt-4">Entre estrelas e caminhos, sempre há uma rota de volta.</p>
            </div>
        </div>
    </div>
</main>
<?php require __DIR__ . '/footer.php'; ?>
