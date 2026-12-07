# Guia de Deploy e Manutenção — HostGator Turbo (cPanel)

Este documento descreve a topologia e o procedimento operacional padrão para hospedar o **Clínica Base** no plano compartilhado HostGator Turbo.

---

## 1. Topologia de Diretórios (Isolamento Estrito)
Para garantir máxima segurança contra exposição de arquivos de configuração (`.env`) e código fonte, a aplicação é separada em duas camadas:

```
/home/usuario/
├── clinicabase/              # Camada privada (App, Vendor, Config, Database, Storage)
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── storage/
│   ├── vendor/
│   ├── .env                  # Protegido fora da raiz pública
│   └── artisan
│
└── public_html/              # Camada pública exposta na Web
    ├── build/                # Assets compilados via Vite (CSS, JS, Fonts)
    ├── css/filament/         # Assets do Filament
    ├── js/filament/
    ├── fonts/filament/
    ├── index.php             # Ponto de entrada do Laravel
    └── .htaccess             # Regras de reescrita Apache
```

---

## 2. Ponto de Entrada (`index.php` em `public_html`)
O arquivo `~/public_html/index.php` referencia o Laravel na pasta irmã:

```php
<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Carrega o autoloader da pasta privada
require __DIR__.'/../clinicabase/vendor/autoload.php';

// Inicializa a aplicação
$app = require_once __DIR__.'/../clinicabase/bootstrap/app.php';

$app->handleRequest(Request::capture());
```

---

## 3. Configuração de `PUBLIC_PATH` no `.env`
No arquivo `~/clinicabase/.env` do servidor:
```ini
APP_ENV=production
APP_DEBUG=false
APP_URL=https://seudominio.com.br
PUBLIC_PATH=/home/usuario/public_html
```

O `bootstrap/app.php` do projeto já possui a instrução nativa:
```php
if ($publicPath = env('PUBLIC_PATH')) {
    $app->usePublicPath($publicPath);
}
```
Isso garante que todas as chamadas a `public_path()` e uploads de mídia apontem diretamente para `~/public_html`.

---

## 4. Agendamento de Tarefas no cPanel (Cron Jobs)
No cPanel, em **Tarefas Cron**, adicione duas tarefas:

1. **Agendador do Laravel (A cada minuto):**
   ```bash
   * * * * * cd /home/usuario/clinicabase && /usr/local/bin/ea-php84 artisan schedule:run >> /dev/null 2>&1
   ```
   O `schedule:run` dispara automaticamente todas as rotinas programadas em `routes/console.php`:
   - `professionals:deactivate-expired` (a cada 5 min): desativa agendamento online de disponibilidades expiradas.
   - `finance:expire-deposits` (a cada 5 min): cancela reservas particulares com sinal não pago após o prazo limite.
   - `finance:generate-recurrent-payables` (diariamente às `01:00`): gera títulos recorrentes de contas a pagar.
   - `finance:process-subscriptions` (diariamente às `02:00`): emite mensalidades do Cartão de Benefícios e suspende contratos inadimplentes após o prazo de carência.
   - `finance:send-billing-reminders` (diariamente às `08:30`): enfileira lembretes de vencimento (`D-1`) e avisos de atraso (`D+3`) por e-mail.

2. **Processamento de Filas (A cada 5 minutos, parando quando vazia):**
   ```bash
   */5 * * * * cd /home/usuario/clinicabase && /usr/local/bin/ea-php84 artisan queue:work --stop-when-empty >> /dev/null 2>&1
   ```
   Processa o envio assíncrono (`QUEUE_CONNECTION=database`) de recibos em PDF anexados (`PaymentReceiptMail`) e lembretes de cobrança (`ReceivableReminderMail`) sem depender de daemons contínuos ou Supervisor.

---

## 5. Pré-validação com Script Preflight
Antes de apontar o domínio, conecte-se via SSH e execute:
```bash
cd ~/clinicabase
php scripts/preflight.php
```
Ele valida versão do PHP (8.4+), extensões obrigatórias (`intl`, `gd`, `zip`, `pdo_mysql`) e permissões de escrita de diretório.
