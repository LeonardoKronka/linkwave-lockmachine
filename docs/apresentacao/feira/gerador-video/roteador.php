<?php
// Servidor local do gerador de vídeo: serve a página, o modelo 3D, as fontes e as imagens do projeto,
// e recebe o MP4 em partes (POST /salvar?parte=N) para gravar em saida/.
$projeto = realpath(__DIR__ . '/../../../..');
$aqui = __DIR__;
$caminho = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

if ($caminho === '/salvar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $parte = isset($_GET['parte']) ? (int) $_GET['parte'] : 0;
    $nome = isset($_GET['nome']) ? preg_replace('/[^A-Za-z0-9._-]/', '', $_GET['nome']) : 'video.mp4';
    if (!is_dir("$aqui/saida")) mkdir("$aqui/saida");
    $destino = "$aqui/saida/$nome";
    $dados = file_get_contents('php://input');
    file_put_contents($destino, $dados, $parte === 0 ? 0 : FILE_APPEND);
    header('Content-Type: application/json');
    echo json_encode(['ok' => true, 'parte' => $parte, 'recebido' => strlen($dados), 'total' => filesize($destino)]);
    exit;
}

$mapa = [
    '/' => "$aqui/index.html",
    '/index.html' => "$aqui/index.html",
    '/modelo.json' => "$projeto/firmware/caixa-3d/previa/modelo.json",
    '/fonts.css' => "$projeto/assets/fonts/fonts.css",
    '/archivo-latin.woff2' => "$projeto/assets/fonts/archivo-latin.woff2",
    '/archivo-latin-ext.woff2' => "$projeto/assets/fonts/archivo-latin-ext.woff2",
    '/martianmono-latin.woff2' => "$projeto/assets/fonts/martianmono-latin.woff2",
    '/martianmono-latin-ext.woff2' => "$projeto/assets/fonts/martianmono-latin-ext.woff2",
    '/icone-lockmachine.svg' => "$projeto/app/icons/icon.svg",
    '/marca-linkwave.svg' => "$projeto/assets/img/favicon.svg",
    '/qr-app.png' => "$projeto/docs/banner/qr-lockmachine-app.png",
    '/app-painel.png' => "$aqui/app-painel.png",
    '/app-funcionario.png' => "$aqui/app-funcionario.png",
];
if (preg_match('#^/saida/([A-Za-z0-9._-]+)$#', $caminho, $m)) $mapa[$caminho] = "$aqui/saida/" . $m[1];

if (!isset($mapa[$caminho]) || !is_file($mapa[$caminho])) {
    http_response_code(404);
    echo 'nao encontrado';
    exit;
}
$arquivo = $mapa[$caminho];
$tipos = ['html' => 'text/html; charset=utf-8', 'json' => 'application/json', 'css' => 'text/css', 'woff2' => 'font/woff2',
    'svg' => 'image/svg+xml', 'png' => 'image/png', 'mp4' => 'video/mp4'];
$ext = strtolower(pathinfo($arquivo, PATHINFO_EXTENSION));
header('Content-Type: ' . ($tipos[$ext] ?? 'application/octet-stream'));
header('Cache-Control: no-store');
header('Content-Length: ' . filesize($arquivo));
readfile($arquivo);
