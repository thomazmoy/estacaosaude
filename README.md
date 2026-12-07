# Clínica Base — Sistema Integrado de Saúde & Gestão Médica

Sistema completo, moderno e flexível desenvolvido sob medida para clínicas médicas, odontológicas e centros de diagnóstico. Construído com **Laravel 13**, **PHP 8.4+**, **Filament Admin v5**, **Livewire 4**, **Vite** e **Tailwind CSS**.

Projetado especificamente para rodar com máxima estabilidade e performance tanto em ambiente de desenvolvimento local quanto em hospedagens compartilhadas como a **HostGator (Plano Turbo com cPanel)**.

---

## 🌟 Principais Recursos

### 1. Painel Administrativo de Alta Performance (Filament v5)
- **Acesso Seguro em `/admin`:** Gestão de usuários com perfis (`Administrador`, `Editor de Conteúdo`) e políticas de autorização estritas (Policy).
- **Configurações Gerais da Clínica (`ManageSiteSettings`):**
  - Dados da clínica (nome, slogan, telefone fixo, WhatsApp comercial, horários).
  - Cores institucionais personalizáveis em tempo real.
  - Endereço completo e link do Google Maps.
  - Links oficiais das redes sociais.
  - **Segurança Anti-Spam com Cloudflare Turnstile:** Configuração de Chave do Site e Chave Secreta gravada no banco com **criptografia de ponta a ponta** (cast `encrypted`).
- **Gestão Completa de Conteúdo:**
  - 10 Páginas institucionais com edição de texto e metadados SEO.
  - Consultas e Especialidades Médicas com valores e descrições.
  - Exames Laboratoriais e Diagnósticos por Imagem com orientações de preparo.
  - Combos e Check-ups preventivos com associação dinâmica de procedimentos e economia calculada.
  - Corpo Clínico (médicos e especialistas com registro CRM/CRO e biografia).
  - Depoimentos de Pacientes com sistema de 5 estrelas.
  - Banners promocionais com controle de ordem e links.
  - Parceiros e Convênios.
  - Menus de Navegação estruturados (Cabeçalho e Rodapé).
  - Planos do Cartão de Benefícios com listagem dinâmica de vantagens.
  - Leads do Cartão de Benefícios e Mensagens de Contato recebidas com acompanhamento de status.

### 2. Agenda Médica & Agendamento Online em Tempo Real
- **Grade Semanal Flexível:** Cada profissional possui regras configuráveis de dia da semana, horários de início/fim e duração dos slots.
- **Bloqueios e Exceções:** Cadastro de ausências, feriados e bloqueios específicos por médico ou para toda a clínica.
- **Cálculo Dinâmico de Vagas Livres:** Endpoint em tempo real que calcula vagas disponíveis no dia selecionado, respeitando antecedência mínima e eliminando conflitos.
- **Proteção Concorrente Transacional:** Bloqueio pessimista de banco (`lockForUpdate` em transação) contra duplo agendamento no mesmo horário.
- **Cancelamento Seguro por Token:** Cada reserva gera um token hash criptográfico exclusivo de 64 caracteres permitindo cancelamento com 1 clique pelo paciente sem exigir login.

### 3. Site Institucional Moderno & Responsivo (10 Páginas)
Construído com componentes Blade limpos e estilizado com **Tailwind CSS v4** compilado via **Vite**:
1. **Início (`/`):** Hero moderno, diferenciais, destaques de especialidades, exames, check-ups, clube de benefícios e depoimentos.
2. **Sobre (`/sobre`):** História da clínica, missão, visão e valores.
3. **Consultas (`/consultas`):** Catálogo de especialidades com busca em tempo real e valores.
4. **Exames (`/exames`):** Lista completa de exames laboratoriais e diagnósticos por imagem com preparo orientativo.
5. **Combos (`/combos`):** Pacotes preventivos com economia real e lista de itens inclusos.
6. **Agendamento Online (`/agendamento-online`):** Fluxo intuitivo em 4 passos com seleção interativa de horários livres em tempo real.
7. **Equipe (`/equipe`):** Corpo clínico com CRM/RQE e botão direto para agendar com o profissional.
8. **Blog (`/blog`):** Artigos educativos sobre saúde e prevenção.
9. **Cartão de Benefícios (`/cartao-de-beneficios`):** Dois canais distintos de contratação (WhatsApp comercial direto ou formulário para retorno que salva lead no painel; **sem coleta desnecessária de CPF**).
10. **Contato (`/contato`):** Informações de localização, horário de funcionamento, mapa e formulário protegido contra spam.

### 4. SEO Técnico e Conformidade LGPD
- **Preservação de SEO com Redirecionamentos 301 Automáticos:** A alteração de qualquer slug de página, especialidade ou exame no painel gera automaticamente uma entrada de redirecionamento 301 da URL antiga para a nova.
- **Dados Estruturados Schema.org:** Marcação JSON-LD oficial do tipo `MedicalClinic`.
- **Sitemap XML Dinâmico (`/sitemap.xml`) e Robots.txt (`/robots.txt`):** Indexação otimizada e blindagem das rotas administrativas.
- **Banner de Cookies & LGPD:** Notificação de consentimento no rodapé e registro de hash de IP e timestamp nos formulários de envio.

### 5. Módulo Financeiro Multiunidade Completo
- **Precisão Monetária & Livro-Caixa Imutável:** Valores armazenados em centavos inteiros (`Money` + `MoneyCast`), snapshot de preços em atendimentos e livro-caixa único (`financial_transactions`) onde correções ocorrem exclusivamente por estorno.
- **Isolamento Estrito por Unidade (`BelongsToClinicUnit`):** Caixas físicos, contas bancárias, títulos e relatórios segregados por unidade; apenas o Superadministrador acessa visão consolidada.
- **Contas a Receber, Sinal Opcional e Caixa Diário:** Baixas totais/parciais com `lockForUpdate`, parcelamento sem perda de centavos, controle opcional de sinal de agendamento (24h de reserva e reembolso integral com ≥ 24h), frente de caixa de balcão com abertura, sangria, suprimento e conferência de fechamento.
- **Convênios, Comissões Médicas e Cartão de Benefícios:** Lotes internos de faturamento de convênios com glosas/recursos e coparticipação separada (`-COP`), repasse médico em regime de caixa (percentual ou fixo) gerando conta a pagar, e assinaturas recorrentes do clube com desconto automático no agendamento.
- **DRE Gerencial, Exportações, Recibos e Auditoria LGPD:** Dashboard de KPIs (inadimplência, ticket médio e impacto de no-show), DRE exportável em PDF (`barryvdh/laravel-dompdf`) e Excel (`maatwebsite/excel`), recibo do paciente imprimível/PDF com CPF mascarado e envio por fila `database`, cobrança amigável via `wa.me`/e-mail sem expor dados clínicos, e trilha de auditoria imutável (`financial_audit_logs`).

---

## 💻 Requisitos do Ambiente

- **PHP:** `8.4.1` ou superior (com extensões `pdo_mysql`, `intl`, `gd`, `zip`, `mbstring`, `openssl`, `curl`).
- **Banco de Dados:** MySQL 8.0+ ou MariaDB 10.4+.
- **Node.js (para compilação local dos assets):** v22+ ou v24 LTS.
- **Composer:** v2.7+.

---

## 🚀 Instalação e Execução Local

```bash
# 1. Clone o repositório ou acesse a pasta
cd /Applications/XAMPP/xamppfiles/htdocs/clinicabase

# 2. Instale as dependências PHP
composer install

# 3. Configure o arquivo .env
cp .env.example .env
php artisan key:generate

# Configure o banco no .env:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=clinicabase
# DB_USERNAME=root
# DB_PASSWORD=

# 4. Execute as migrações e popule o banco com dados iniciais
php artisan migrate:fresh --seed

# 5. Instale as dependências e compile os assets do site
npm install
npm run build

# 6. Inicie o servidor local (ou use o Apache do XAMPP)
php artisan serve
```

---

## 🔑 Credenciais Iniciais de Acesso

Ao rodar `php artisan db:seed`, o seguinte usuário administrador é criado:

- **URL do Painel:** `http://localhost/admin` (ou `http://127.0.0.1:8000/admin`)
- **E-mail:** `admin@clinicabase.com.br`
- **Senha Inicial:** `admin123`

*(Recomenda-se alterar a senha no primeiro acesso através da seção Configurações > Usuários).*

---

## 🧪 Pipeline de Qualidade e Testes Automatizados

O projeto conta com um pipeline de QA automatizado rigoroso configurado em `composer qa`:

```bash
# Executa Pint (estilo), Larastan (análise estática nível 5) e Pest (testes automatizados)
composer qa
```

- **Pint:** Código 100% aderente ao padrão oficial do Laravel.
- **Larastan (PHPStan Nível 5):** Tipagem estrita e zero erros de análise estática.
- **Pest PHP:** 26 testes cobrindo todas as 15 rotas de recursos do painel administrativo, autenticação, controle de permissões por role, criptografia de chaves, agendamento com cancelamento por token, cálculo de slots livres e redirecionamentos 301.

---

## 🌐 Deploy na HostGator Turbo (cPanel)

Para implantar na hospedagem compartilhada da HostGator (Plano Turbo), siga o passo a passo documentado em detalhe em [`docs/deploy-hostgator.md`](docs/deploy-hostgator.md):

1. **Configuração de Versão do PHP no cPanel:** Selecione PHP 8.4 ou 8.5 no MultiPHP Manager.
2. **Estrutura de 2 Pastas:**
   - Pasta da Aplicação: `~/clinicabase` (todos os arquivos do projeto, exceto a pasta `public`).
   - Pasta Pública: `~/public_html` (conteúdo da pasta `public` do projeto).
3. **Edição do `~/public_html/index.php`:**
   ```php
   require __DIR__.'/../clinicabase/vendor/autoload.php';
   $app = require_once __DIR__.'/../clinicabase/bootstrap/app.php';
   ```
4. **Verificação Pré-Deploy:**
   Execute o script de diagnóstico incluído:
   ```bash
   php scripts/preflight.php
   ```

---

## 📄 Licença

Este projeto é desenvolvido para uso comercial exclusivo da Clínica Base. Todos os direitos reservados.
