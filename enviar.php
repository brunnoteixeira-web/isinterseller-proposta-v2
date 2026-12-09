<?php
/**
 * IS Interseller: envio do formulário de contato por e-mail.
 * Roda na hospedagem (HostGator/cPanel) usando a função mail() do servidor.
 */

// ---------------------------------------------------------------------------
// Configuração
// ---------------------------------------------------------------------------
$DESTINO   = 'contato@isinterseller.com.br';   // quem recebe os contatos
// O e-mail da IS fica no Microsoft 365, que só aceita mensagens "de" @isinterseller.com.br
// enviadas pelos servidores da Microsoft (SPF). Por isso o site envia com o endereço
// do próprio servidor da HostGator; o "Responder para" aponta para quem preencheu.
$REMETENTE = 'isinte56@br754.hostgator.com.br';
$LIMITE_ENVIOS_POR_IP = 5;                     // máximo de envios...
$JANELA_SEGUNDOS      = 600;                   // ...a cada 10 minutos

$ASSUNTOS = [
    'beneficios'   => 'Gestão de Benefícios Corporativos',
    'empresariais' => 'Outros Seguros Empresariais (D&O, Patrimonial, Frota)',
    'pessoal'      => 'Seguros para Você (Auto, Vida, Saúde, Residencial)',
];

// ---------------------------------------------------------------------------
// Resposta: JSON para o site (fetch) ou redirecionamento sem JavaScript
// ---------------------------------------------------------------------------
$querJson = isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false;

function responder($ok, $status = 200, $erro = '')
{
    global $querJson;
    http_response_code($status);
    if ($querJson) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($ok ? ['ok' => true] : ['ok' => false, 'erro' => $erro], JSON_UNESCAPED_UNICODE);
    } else {
        header('Location: ./?' . ($ok ? 'enviado=1' : 'erro=1') . '#contato', true, 303);
    }
    exit;
}

function campo($nome, $max)
{
    $v = isset($_POST[$nome]) ? (string) $_POST[$nome] : '';
    $v = trim(preg_replace('/[\r\n\t]+/', ' ', $v));   // sem quebras de linha (evita injeção de cabeçalho)
    $v = strip_tags($v);
    if (function_exists('mb_substr')) {
        return mb_substr($v, 0, $max, 'UTF-8');
    }
    return substr($v, 0, $max);
}

date_default_timezone_set('America/Sao_Paulo');
header('X-Robots-Tag: noindex, nofollow');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    responder(false, 405, 'Método não permitido.');
}

// Anti-spam 1: campo invisível preenchido = robô. Finge sucesso e não envia.
if (!empty($_POST['website'])) {
    responder(true);
}

// Anti-spam 2: limite de envios por IP
$ip = $_SERVER['REMOTE_ADDR'] ?? 'desconhecido';
$arquivoLimite = rtrim(sys_get_temp_dir(), '/') . '/isinterseller_form_' . hash('sha256', $ip);
$agora = time();
$envios = [];
if (is_file($arquivoLimite)) {
    $envios = array_filter(
        array_map('intval', explode(',', (string) @file_get_contents($arquivoLimite))),
        function ($t) use ($agora, $JANELA_SEGUNDOS) { return $t > $agora - $JANELA_SEGUNDOS; }
    );
}
if (count($envios) >= $LIMITE_ENVIOS_POR_IP) {
    responder(false, 429, 'Muitos envios em pouco tempo. Tente novamente em alguns minutos.');
}

// Validação
$nome    = campo('nome', 120);
$empresa = campo('empresa', 160);
$contato = campo('contato', 160);
$assunto = campo('assunto', 30);

if ($nome === '' || $contato === '') {
    responder(false, 422, 'Preencha nome e e-mail ou WhatsApp.');
}
if (!isset($ASSUNTOS[$assunto])) {
    $assunto = 'beneficios';
}

// Monta o e-mail
$emailValido = filter_var($contato, FILTER_VALIDATE_EMAIL) !== false;
$assuntoTxt  = $ASSUNTOS[$assunto];

$titulo = 'Novo contato pelo site: ' . $nome . ($empresa !== '' ? ' (' . $empresa . ')' : '');
$corpo  = "Novo contato recebido pelo site da IS Interseller.\n\n"
        . "Nome: {$nome}\n"
        . "Empresa: " . ($empresa !== '' ? $empresa : '-') . "\n"
        . "E-mail ou WhatsApp: {$contato}\n"
        . "Interesse principal: {$assuntoTxt}\n\n"
        . "Enviado em: " . date('d/m/Y H:i') . "\n"
        . "Página: " . ($_SERVER['HTTP_HOST'] ?? '') . "\n";

$cabecalhos   = [];
$cabecalhos[] = 'MIME-Version: 1.0';
$cabecalhos[] = 'Content-Type: text/plain; charset=UTF-8';
$cabecalhos[] = 'Content-Transfer-Encoding: 8bit';
$cabecalhos[] = 'From: =?UTF-8?B?' . base64_encode('Site IS Interseller') . "?= <{$REMETENTE}>";
if ($emailValido) {
    $cabecalhos[] = 'Reply-To: ' . $contato;
}

$enviado = @mail(
    $DESTINO,
    '=?UTF-8?B?' . base64_encode($titulo) . '?=',
    $corpo,
    implode("\r\n", $cabecalhos)
);

if (!$enviado) {
    responder(false, 500, 'Falha ao enviar.');
}

$envios[] = $agora;
@file_put_contents($arquivoLimite, implode(',', $envios));

responder(true);
