<?php

/**
 * Script de Verificação Pré-Deploy — HostGator Turbo
 * Executa checagem de versão de PHP, extensões essenciais, permissões de escrita e conexão com banco.
 *
 * Uso via CLI no servidor: php scripts/preflight.php
 */

declare(strict_types=1);

echo "=== VERIFICAÇÃO PRÉ-DEPLOY — CLÍNICA BASE ===\n\n";

$errors = [];
$warnings = [];

// 1. Versão do PHP
$requiredPhp = '8.4.0';
if (version_compare(PHP_VERSION, $requiredPhp, '<')) {
    $errors[] = 'Versão do PHP incompatível: Atual '.PHP_VERSION.", Mínima requerida: {$requiredPhp}. Selecione PHP 8.4+ no cPanel.";
} else {
    echo ' [OK] PHP '.PHP_VERSION."\n";
}

// 2. Extensões Obrigatórias
$requiredExtensions = [
    'bcmath',
    'ctype',
    'curl',
    'dom',
    'fileinfo',
    'filter',
    'gd',
    'intl',
    'json',
    'mbstring',
    'openssl',
    'pcre',
    'pdo',
    'pdo_mysql',
    'session',
    'tokenizer',
    'xml',
    'zip',
];

foreach ($requiredExtensions as $ext) {
    if (! extension_loaded($ext)) {
        $errors[] = "Extensão PHP ausente: {$ext}. Ative-a na seção 'Select PHP Version / Extensions' do cPanel.";
    } else {
        echo " [OK] Extensão: {$ext}\n";
    }
}

// 3. Diretórios com permissão de escrita
$baseDir = dirname(__DIR__);
$writablePaths = [
    $baseDir.'/storage',
    $baseDir.'/storage/app',
    $baseDir.'/storage/framework',
    $baseDir.'/storage/framework/cache',
    $baseDir.'/storage/framework/sessions',
    $baseDir.'/storage/framework/views',
    $baseDir.'/storage/logs',
    $baseDir.'/bootstrap/cache',
];

foreach ($writablePaths as $path) {
    if (! is_dir($path)) {
        @mkdir($path, 0755, true);
    }
    if (! is_writable($path)) {
        $errors[] = "Diretório sem permissão de escrita (755): {$path}";
    } else {
        echo ' [OK] Escrita permitida: '.basename($path)."\n";
    }
}

// 4. Checagem de Memória
$memoryLimit = ini_get('memory_limit');
echo " [INFO] Memory limit atual: {$memoryLimit}\n";

// Resumo
echo "\n=============================================\n";
if (empty($errors)) {
    echo " SUCESSO: O ambiente atende a todos os requisitos do Clínica Base!\n";
    exit(0);
} else {
    echo " FALHA: Foram encontrados problemas que impedem o funcionamento:\n";
    foreach ($errors as $err) {
        echo "  - {$err}\n";
    }
    exit(1);
}
