# Plano de Implementação e Estado do Projeto — Clínica Base

> **Última Atualização:** 08/10/2026  
> **Status Geral do Projeto:** 100% Implementado, Testado e Homologado (Release `v1.0.0`)  
> **Stack:** Laravel 13 (`v13.35.0`), Filament 5 (`v5.10.1`), Livewire 4 (`v4.4.7`), Pest 4 (`v4.7.8`), Vite (`v8.3.3`), Tailwind CSS v4.

---

## Resumo Executivo do Plano

| Bloco | Escopo | Status | Evidências / Entregáveis Principais |
|---|---|:---:|---|
| **Bloco 0** | Governança e Regras Anti-Alucinação | [x] Concluído | `AGENTE.md`, `docs/decisoes.md`, 7 Skills em `.agents/skills/` |
| **Bloco 1** | Fundação do Projeto Laravel 13 & Filament | [x] Concluído | `composer.json`, `app/Providers/Filament/AdminPanelProvider.php`, `package.json` |
| **Bloco 2** | Compatibilidade com HostGator Turbo | [x] Concluído | `scripts/preflight.php`, `docs/deploy-hostgator.md`, páginas de erro `404/500/503` |
| **Bloco 3** | Modelo de Dados, Slugs e Redirects 301 | [x] Concluído | 15 migrations, 18 models, 3 enums, `HasSlug` trait, seeders realistas |
| **Bloco 4** | Painel Filament — Núcleo, Perfis e Configurações | [x] Concluído | `UserResource`, `UserPolicy`, `ManageSiteSettings` com Turnstile criptografado |
| **Bloco 5** | Painel Filament — Conteúdo Institucional | [x] Concluído | 12 Resources (Páginas, Consultas, Exames, Combos, Equipe, Banners, etc.) |
| **Bloco 5B** | Painel Filament — Agenda & Agendamento | [x] Concluído | `ProfessionalResource`, `AppointmentResource`, `ScheduleExceptionResource` |
| **Bloco 6** | Site Institucional Vite + Tailwind (10 Páginas) | [x] Concluído | 10 páginas Blade, busca dinâmica, agendamento online em 4 passos com lock |
| **Bloco 7** | SEO Técnico, LGPD e Acessibilidade | [x] Concluído | `/sitemap.xml`, `/robots.txt`, Schema.org `MedicalClinic`, consentimento LGPD |
| **Bloco 8** | Testes Automatizados e Análise Estática | [x] Concluído | 26 testes Pest (84 asserções), Pint aprovado, Larastan Nível 5 (0 erros) |
| **Bloco 9** | Geração de ZIPs de Atualização | [-] Suprimido | Suprimido conforme decisão **ADR D-17** (deploy direto via git/cPanel) |
| **Bloco 10** | Documentação e Entrega Final | [x] Concluído | `README.md`, `docs/deploy-hostgator.md`, tag git `v1.0.0` |

---

## Detalhamento do Plano por Bloco

### [x] Bloco 0: Governança, Repositório Git e Protocolo Anti-Alucinação
- [x] Criação do repositório git local em `/Applications/XAMPP/xamppfiles/htdocs/clinicabase`.
- [x] Redação do manifesto de governança [AGENTE.md](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/AGENTE.md) com diretrizes DevSecOps e limites éticos/segurança.
- [x] Registro de Decisões Arquiteturais (ADRs D-01 a D-17) em [docs/decisoes.md](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/docs/decisoes.md).
- [x] Implementação de 7 skills customizadas em `.agents/skills/`:
  - [x] `verificacao-de-fatos`: Protocolo estrito de checagem em código fonte real.
  - [x] `filament-no-projeto`: Padrões de arquitetura para Filament 5.
  - [x] `hostgator-compartilhada`: Regras de execução e limitações de servidor compartilhado.
  - [x] `site-publico-vite-tailwind`: Padrões visuais e componentes Blade.
  - [x] `slugs-e-urls-dinamicas`: Gestão de rotas dinâmicas e 301.
  - [x] `testes-pest`: Padrões de testes e isolamento de regras críticas.
  - [x] `seo-lgpd-clinica`: Conformidade com LGPD, CFM e Schema.org.

### [x] Bloco 1: Fundação do Projeto Laravel 13 e Ferramentas de Qualidade
- [x] Setup inicial do Laravel 13 com PHP 8.4+ platform baseline (`8.4.1`).
- [x] Instalação do Filament Admin v5 e Livewire 4.
- [x] Provedor do painel configurado em [AdminPanelProvider.php](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/app/Providers/Filament/AdminPanelProvider.php) com path `/admin`.
- [x] Configuração da pipeline de qualidade em `composer qa`: Pest PHP, Larastan (Nível 5) e Laravel Pint.
- [x] Setup do banco de dados `clinicabase` em MySQL/MariaDB com fallback de teste em SQLite in-memory.

### [x] Bloco 2: Compatibilidade com HostGator Turbo e Deploy Compartilhado
- [x] Criação do script de diagnóstico de infraestrutura [scripts/preflight.php](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/scripts/preflight.php).
- [x] Customização das páginas de erro HTTP em Blade:
  - [x] [404.blade.php](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/resources/views/errors/404.blade.php) (Página não encontrada).
  - [x] [500.blade.php](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/resources/views/errors/500.blade.php) (Erro interno).
  - [x] [503.blade.php](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/resources/views/errors/503.blade.php) (Modo manutenção).
- [x] Elaboração do guia de implantação em [docs/deploy-hostgator.md](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/docs/deploy-hostgator.md) com separação `~/clinicabase` e `~/public_html`.

### [x] Bloco 3: Modelo de Dados, Slugs e Redirects 301
- [x] 15 Migrations criadas e executadas:
  - [x] `users` com coluna `role` (Enum `UserRole`: Admin, Editor, Patient).
  - [x] `site_settings` com encriptação de segredos.
  - [x] `slugs` polimórfica e `redirects` com código HTTP (301/302).
  - [x] `pages`, `consultations`, `exams`, `combos`, `combo_items`.
  - [x] `team_members`, `testimonials`, `banners`, `partners`.
  - [x] `menus`, `menu_items`, `contact_messages`.
  - [x] `benefit_card_plans`, `benefit_card_leads`.
  - [x] `professionals`, `schedule_rules`, `schedule_exceptions`, `appointments`.
- [x] Trait [HasSlug](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/app/Models/Concerns/HasSlug.php) para geração de slugs e criação automática de redirecionamentos 301 ao alterar caminhos.
- [x] Seeders realistas em [DatabaseSeeder.php](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/database/seeders/DatabaseSeeder.php) cobrindo todos os módulos do sistema.

### [x] Bloco 4: Painel Filament — Núcleo, Autorização e Configurações
- [x] Autenticação e tela de login protegida em `/admin/login`.
- [x] Gerenciamento de usuários em [UserResource](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/app/Filament/Resources/Users/UserResource.php).
- [x] Política de acesso estrita em [UserPolicy](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/app/Policies/UserPolicy.php) (Editor não acessa configurações do site e usuários não podem se autoexcluir).
- [x] Página customizada [ManageSiteSettings](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/app/Filament/Pages/ManageSiteSettings.php) para gestão de dados da clínica, cores, links sociais e chaves do Cloudflare Turnstile com segredo criptografado.
- [x] Localização integral em Português do Brasil (pt_BR):
  - [x] Página inicial com título `"Painel Administrativo"` e rota [Dashboard](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/app/Filament/Pages/Dashboard.php).
  - [x] Remoção de widgets em inglês de desenvolvedor (`FilamentInfoWidget`).
  - [x] Todos os 5 enums implementando contratos oficiais `HasLabel` e `HasColor` do Filament.
  - [x] 100% dos formulários (Schemas) e tabelas (Tables) dos 16 Resources com rótulos `->label()` em português brasileiro e moeda em `R$` (`BRL`).
  - [x] Arquivos de tradução e validação oficiais em `lang/pt_BR/`.

### [x] Bloco 5: Painel Filament — Conteúdo Institucional (12 Resources)
- [x] [PageResource](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/app/Filament/Resources/Pages/PageResource.php) (Páginas institucionais com SEO).
- [x] [ConsultationResource](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/app/Filament/Resources/Consultations/ConsultationResource.php) (Especialidades médicas).
- [x] [ExamResource](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/app/Filament/Resources/Exams/ExamResource.php) (Exames laboratoriais e imagem com preparo).
- [x] [ComboResource](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/app/Filament/Resources/Combos/ComboResource.php) (Check-ups preventivos com associação dinâmica).
- [x] [TeamMemberResource](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/app/Filament/Resources/TeamMembers/TeamMemberResource.php) (Corpo clínico com CRM e bio).
- [x] [TestimonialResource](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/app/Filament/Resources/Testimonials/TestimonialResource.php) (Depoimentos e avaliação por estrelas).
- [x] [BannerResource](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/app/Filament/Resources/Banners/BannerResource.php) (Banners rotativos com ordem).
- [x] [ConvenioResource](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/app/Filament/Resources/Convenios/ConvenioResource.php) (Gestão unificada de convênios médicos e odontológicos).
- [x] [MenuResource](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/app/Filament/Resources/Menus/MenuResource.php) (Menus de cabeçalho e rodapé).
- [x] [BenefitCardPlanResource](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/app/Filament/Resources/BenefitCardPlans/BenefitCardPlanResource.php) (Planos do clube).
- [x] [BenefitCardLeadResource](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/app/Filament/Resources/BenefitCardLeads/BenefitCardLeadResource.php) (Leads comerciais com status).
- [x] [ContactMessageResource](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/app/Filament/Resources/ContactMessages/ContactMessageResource.php) (Mensagens recebidas de contato).

### [x] Bloco 5B: Painel Filament — Agenda & Agendamento em Tempo Real
- [x] [ProfessionalResource](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/app/Filament/Resources/Professionals/ProfessionalResource.php) com grade de horários semanais (`ScheduleRules`).
- [x] [ScheduleExceptionResource](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/app/Filament/Resources/ScheduleExceptions/ScheduleExceptionResource.php) para ausências, feriados e bloqueios.
- [x] [AppointmentResource](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/app/Filament/Resources/Appointments/AppointmentResource.php) para gestão dos agendamentos recebidos e status.

### [x] Bloco 6: Site Institucional em Vite + Tailwind (10 Páginas)
- [x] Layout mestre responsivo [site.blade.php](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/resources/views/layouts/site.blade.php) com dados dinâmicos do banco, menu dinâmico, WhatsApp flutuante e banner de cookies LGPD.
- [x] 10 Páginas institucionais integradas:
  1. [x] `/` ([home.blade.php](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/resources/views/site/home.blade.php))
  2. [x] `/sobre` ([about.blade.php](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/resources/views/site/about.blade.php))
  3. [x] `/consultas` ([consultations.blade.php](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/resources/views/site/consultations.blade.php)) com busca instantânea
  4. [x] `/exames` ([exams.blade.php](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/resources/views/site/exams.blade.php)) com orientações de preparo
  5. [x] `/combos` ([combos.blade.php](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/resources/views/site/combos.blade.php)) com detalhamento e economia
  6. [x] `/equipe` ([team.blade.php](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/resources/views/site/team.blade.php))
  7. [x] `/blog` ([blog.blade.php](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/resources/views/site/blog.blade.php))
  8. [x] `/cartao-de-beneficios` ([benefit-card.blade.php](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/resources/views/site/benefit-card.blade.php)) com captação de leads
  9. [x] `/contato` ([contact.blade.php](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/resources/views/site/contact.blade.php)) com formulário protegido por Turnstile
  10. [x] `/agendamento-online` ([appointment.blade.php](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/resources/views/site/appointment.blade.php)) com fluxo em 4 passos.
- [x] Agendamento Online em tempo real via [AppointmentController](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/app/Http/Controllers/AppointmentController.php) e [ScheduleService](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/app/Services/ScheduleService.php):
  - [x] Cálculo dinâmico de horários vagos (`/agendamento/horarios-disponiveis`).
  - [x] Bloqueio transacional pessimista (`lockForUpdate`) contra concorrência e duplo agendamento.
  - [x] Token criptográfico SHA-256 de 64 caracteres para cancelamento com 1 clique pelo paciente (`/agendamento/cancelar/{token}`).
- [x] Resolução dinâmica de páginas e procedimentos via [SlugController](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/app/Http/Controllers/SlugController.php) com redirecionamento automático 301.

### [x] Bloco 7: SEO Avançado, Acessibilidade e LGPD
- [x] Sitemap XML dinâmico gerado em `/sitemap.xml` via [SeoController](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/app/Http/Controllers/SeoController.php).
- [x] `robots.txt` dinâmico em `/robots.txt` blindando a área administrativa `/admin/`.
- [x] Metadados e dados estruturados Schema.org JSON-LD do tipo `MedicalClinic`.
- [x] Conformidade LGPD e CFM: consentimento explícito, registro de hash de IP e timestamp nos envios, e ausência de campos invasivos desnecessários.
- [x] Acessibilidade WCAG 2.2 AA (contraste semântico, labels descritivos, tags ARIA).

### [x] Bloco 8: Bateria de Testes Automatizados e Análise Estática
- [x] **Pest PHP:** 26 testes de Feature/Unit com 84 asserções, 100% aprovados:
  - [x] Acesso e políticas do painel Filament (`AdminPanelTest.php`).
  - [x] 10 Páginas institucionais, slots de agenda, reserva online, cancelamento por token e redirects 301 (`SitePagesTest.php`).
  - [x] Integridade de models, segurança criptográfica e traits (`ModelTest.php`).
- [x] **Laravel Pint:** 100% de conformidade com os padrões oficiais de estilo do framework.
- [x] **Larastan (PHPStan):** Nível 5 de análise estática estrita aprovado com 0 erros.

### [-] Bloco 9: Distribuição de Atualizações em Pacote ZIP
- [-] **Suprimido formalmente via ADR D-17:** A gestão de versões e releases é realizada de maneira direta via controle de versão Git e sincronização via cPanel, eliminando arquivos ZIP intermediários desnecessários.

### [x] Bloco 10: Documentação e Homologação Final
- [x] [README.md](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/README.md) completo com visão do sistema, guia de instalação, credenciais padrão e pipeline de QA.
- [x] [docs/deploy-hostgator.md](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/docs/deploy-hostgator.md) com instruções detalhadas de publicação em hospedagem compartilhada HostGator Turbo.
- [x] Versão final taggeada no repositório como `v1.0.0`.

---

## Módulo Financeiro (em andamento)

Plano completo em blocos F0 a F9 (decisões D-19 a D-27 em [docs/decisoes.md](file:///Applications/XAMPP/xamppfiles/htdocs/clinicabase/docs/decisoes.md)).

| Bloco | Escopo | Status |
|---|---|:---:|
| **F0** | Fundação: `Money`, enums, permissões `finance.*`, perfil Financeiro, unidade por usuário, escopo por unidade, PDF/Excel | [x] Concluído |
| **F1** | Cadastros financeiros | [x] Concluído |
| **F2** | Contas a receber e recebimentos | [x] Concluído |
| **F2B** | Sinal de agendamento (opcional) | [x] Concluído |
| **F3** | Contas a pagar e fluxo de caixa | [x] Concluído |
| **F4** | Caixa diário por unidade | [x] Concluído |
| **F5** | Convênios: lotes e glosas | [x] Concluído |
| **F6** | Repasse e comissão (regime de caixa) | [ ] Pendente |
| **F7** | Cartão de Benefícios: cobrança recorrente | [ ] Pendente |
| **F8** | Dashboard, relatórios e exportação | [ ] Pendente |
| **F9** | Recibos, cobrança, auditoria e conformidade | [ ] Pendente |

### [x] F5: Convênios — Tabela de Preços, Lotes de Faturamento e Glosas
- [x] Enums `InsuranceBatchStatus` (Draft, Submitted, Paid, PartiallyGlosado, Cancelled) e `GlosaStatus` (Pending, Accepted, Appealed, Recovered).
- [x] Tabelas `convenio_prices` (contratos por convênio × procedimento com código TUSS, coparticipação e vigência), `insurance_batches` (lotes mensais de faturamento por unidade e operadora) e `insurance_batch_items` (guias vinculadas aos títulos a receber).
- [x] Models `ConvenioPrice`, `InsuranceBatch`, `InsuranceBatchItem` com `BelongsToClinicUnit` e `MoneyCast`.
- [x] Serviço de domínio `InsuranceBatchService` implementando:
  - Consulta contratual de preços de convênio com suporte a coparticipação e vigência.
  - Geração de lotes mensais com numeração única, agrupamento de títulos elegíveis e cálculo de valores faturados.
  - Envio de lote com registro de data e trava de integridade.
  - Apontamento de glosas por guia com justificativa e interposição de recurso formal.
  - Conciliação financeira do lote: liquidação em conta bancária/caixa, crédito no livro-caixa e baixa automática dos títulos a receber correspondentes.
  - Tratamento de títulos glosados com status `ReceivableStatus::Disallowed`.
  - Cancelamento seguro de lotes não liquidados com liberação dos títulos para novo faturamento.
- [x] Integração no `ReceivableService`: geração automática de faturamento para o convênio e título avulso de coparticipação a ser cobrado no balcão da recepção.
- [x] Políticas de acesso `ConvenioPricePolicy` e `InsuranceBatchPolicy` com isolamento por unidade e permissões RBAC.
- [x] Resources Filament:
  - `ConvenioPriceResource` ("Tabela de Convênios"): formulário com seleção dinâmica de procedimentos, código TUSS e coparticipação.
  - `InsuranceBatchResource` ("Lotes de Convênio"): gestão de lotes com ações de Enviar, Conciliar/Liquidar e Cancelar, além do `ItemsRelationManager` para detalhamento de guias, glosas e recursos.
- [x] 7 testes de Feature em `tests/Feature/FinanceInsuranceBatchTest.php` aprovados (42 asserções). Larastan Nível 5 com 0 erros.

### [x] F4: Caixa Diário por Unidade e Balcão de Recepção
- [x] Enums `CashRegisterStatus` (Open, Closed) e `CashMovementType` (Suprimento, Sangria).
- [x] Tabelas `cash_register_sessions` (sessão de caixa por gaveta/unidade, troco inicial, totais, esperado, contado e diferença apurada) e `cash_register_movements` (sangrias e suprimentos com vínculo contábil).
- [x] Vínculo de chave estrangeira `cash_register_session_id` em `payments` e `financial_transactions`.
- [x] Models `CashRegisterSession` e `CashRegisterMovement` com `BelongsToClinicUnit` e `MoneyCast`.
- [x] Serviço de domínio `CashRegisterService` implementando:
  - Abertura de sessão de caixa com troco inicial e validação contra abertura concorrente na mesma conta/gaveta.
  - Registro de sangria (retirada para cofre) e suprimento (reforço de troco) com atualização em tempo real de saldos e lançamentos automáticos no livro-caixa.
  - Fechamento com conferência física cega/assistida, apurando automaticamente divergência positiva (sobra) ou negativa (falta) e registro de justificativa.
  - Bloqueio rigoroso de movimentações e recebimentos em dinheiro quando a sessão de caixa da gaveta estiver fechada.
  - Reabertura de caixa com auditoria e justificativa obrigatória, restrita a permissões de gestão (`cash_register.reopen`).
- [x] Integração no `ReceivableService` e `PayableService`: recebimentos em dinheiro balcão e saídas em gaveta física exigem caixa aberto e alimentam automaticamente o saldo da sessão ativa.
- [x] Policy `CashRegisterSessionPolicy` cobrindo regras de acesso, isolamento de unidade e permissões RBAC.
- [x] Filament Resource `CashRegisterSessionResource` com tabela de sessões, badges de divergência coloridos e ações modais de Abrir Caixa, Sangria/Suprimento, Fechar Caixa e Reabrir.
- [x] Página dedicada `ReceptionCashierPage` ("Frente de Caixa (Balcão)") com painel de status do caixa físico da recepção, estatísticas em tempo real dos atendimentos do dia e ação rápida de recebimento.
- [x] Ação de **Receber no Balcão** adicionada diretamente na tabela principal de agendamentos (`AppointmentsTable`).
- [x] 11 testes de Feature em `tests/Feature/FinanceCashRegisterTest.php` aprovados (53 asserções). Larastan Nível 5 com 0 erros.

### [x] F3: Contas a Pagar e Fluxo de Caixa
- [x] Enums `PayableStatus` (Pending, Partial, Paid, Cancelled) e `RecurrenceFrequency` (Daily, Weekly, Monthly, Yearly).
- [x] Tabelas `payables`, `payable_payments`, `account_transfers` e chaves estrangeiras vinculadas em `financial_transactions`.
- [x] Models `Payable`, `PayablePayment`, `AccountTransfer` com `BelongsToClinicUnit` e `MoneyCast`.
- [x] Serviço de domínio `PayableService` cobrindo:
  - Criação de despesa avulsa, parcelada com centavos exatos, e recorrente.
  - Baixa de pagamento total/parcial com trava de concorrência (`lockForUpdate`), validação de conta/unidade e registro de saída imutável no livro-caixa.
  - Estorno de pagamento de contas a pagar com reversão de saldo da conta e lançamento compensatório de entrada.
  - Transferência atômica entre contas com ordenação de IDs (`min`/`max`) para prevenção de deadlocks em concorrência.
  - Geração automática de títulos recorrentes idempotente.
- [x] Agendador diário `finance:generate-recurrent-payables` registrado em `routes/console.php`.
- [x] Filament Resource `PayableResource` com formulário de despesa, tabela com filtros avançados e ações de Pagar e Estornar.
- [x] Páginas de Gestão Filament:
  - `CashFlowPage` (Fluxo de Caixa Realizado vs. Previsto com balanço líquido diário).
  - `AccountStatementPage` (Extrato por Conta bancária/caixa com saldo anterior e saldo corrido cronológico).
- [x] 10 testes de Feature em `tests/Feature/FinancePayablesTest.php` aprovados (52 asserções). Larastan Nível 5 com 0 erros.

### [x] F2B: Sinal de Agendamento (Opcional)
- [x] Migration `2026_11_27_210000_add_deposit_fields_to_system_tables.php` adicionando campos de sinal em `site_settings`, `consultations`, `exams`, `combos`, `therapies`, `dentistries` e `appointments`.
- [x] Configuração no painel (`ManageSiteSettings`): aba **Sinal de Agendamento** com switches de ativação, tipo (percentual, valor fixo ou por procedimento), chave PIX com tipo, prazos de expiração (24h) e limite de reembolso (24h de antecedência), e textos explicativos para transparência conforme LGPD/CFM.
- [x] Estado do agendamento `AppointmentStatus::AwaitingDeposit` com badge e prazo limite de pagamento.
- [x] Serviço `DepositService` com cálculo do sinal, expiração com trava de 15 min antes do início, confirmação pela recepção com lançamento no caixa, cancelamento com estorno automático de 100% se feito com $\ge$ 24h de antecedência e retenção (*forfeited*) se feito em prazo inferior.
- [x] Expiração automática de agendamentos com sinal não pago via comando agendado `finance:expire-deposits` executado a cada 5 minutos no scheduler.
- [x] Integração no site institucional: telas `appointment.blade.php`, `appointment-confirmed.blade.php` e `appointment-cancelled.blade.php` exibindo avisos de sinal, dados de PIX e políticas de restituição.
- [x] Ação de **Confirmar Sinal** na tabela de agendamentos (`AppointmentsTable`) com seleção de conta caixa e forma de pagamento.
- [x] Abatimento automático do valor do sinal quando o agendamento concluído gera o título a receber (`ReceivableService`).
- [x] 9 testes de Feature em `tests/Feature/FinanceDepositTest.php` aprovados (36 asserções). Larastan Nível 5 com 0 erros.

### [x] F9: Cobrança, Comprovantes, Auditoria e Conformidade LGPD
- [x] Serviço `PaymentReceiptService` e controller autenticado `FinanceReceiptController`:
  - Emissão de recibo numerado (`REC-U{unidade}-{data}-{id}`) em versão HTML limpa para impressão de balcão e PDF A4 (`barryvdh/laravel-dompdf`), com mascaramento de CPF (`***.456.789-**`) em conformidade LGPD e marca d'água de cancelamento para estornos.
  - Envio assíncrono por e-mail via `PaymentReceiptMail` (`ShouldQueue`, fila `database`) com PDF anexado sob demanda.
- [x] Serviço `BillingNotificationService` e comando agendado `finance:send-billing-reminders` (diário às `08:30`):
  - Link direto `wa.me` sem API paga e Mailable enfileirado `ReceivableReminderMail` para lembretes de véspera (`D-1`) e atraso (`D+3`), omitindo especialidades/diagnósticos em respeito à LGPD e ao sigilo médico (CFM).
  - Ações rápidas integradas em `ReceivablesTable` (Imprimir Recibo, Baixar PDF, Enviar Recibo por E-mail, Cobrar via WhatsApp e Enviar Lembrete por E-mail).
- [x] Trilha de Auditoria Financeira Imutável (`FinancialAuditLog`, `FinancialAuditService` e `FinancialAuditLogResource`):
  - Registro automático de operador, unidade, antes/depois e `ip_hash` (SHA-256) nas operações financeiras, com bloqueio de edição e exclusão no nível do Model e da Policy.
- [x] Revisão de Conformidade LGPD e Integrações Cruzadas:
  - Ocultação da aba financeira no agendamento, coluna de pagamento e histórico financeiro na ficha do cliente para usuários sem permissão financeira (`finance.view` / `receivables.view`).
  - Sincronização ponta a ponta: conciliação de lote de convênio gerando comissão médica em regime de caixa, apuração de glosas acatadas (`glosa_status`) no DRE e quitação da conta a pagar atualizando o fechamento de repasse para `Paid`.
- [x] Documentação atualizada (`README.md`, `docs/deploy-hostgator.md`, `docs/decisoes.md` ADR D-28 e `docs/estado-do-projeto.md`).
- [x] Testes Feature em `tests/Feature/FinanceReceiptsAuditComplianceTest.php` aprovados.

### [x] F8: Relatórios, Dashboard e Exportação (PDF e Excel)
- [x] Serviço de Domínio `FinancialReportService`:
  - `getDashboardFinancialStats`: receita/despesa realizada no mês, saldo consolidado, inadimplência e taxa de no-show com impacto financeiro.
  - `getIncomeStatement`: apuração estruturada do DRE gerencial (Receita Bruta, Deduções de taxas/descontos/glosas, Receita Líquida, Despesas operacionais por categoria, Resultado Líquido e Margem %).
  - `getRevenueByProfessional`: demonstrativo consolidado de atendimentos, faturamento, comissões repassadas e margem da clínica por profissional.
  - `getRevenueByConvenio`: faturamento e recebimentos segregando atendimentos particulares e operadoras.
- [x] Widget Filament `FinanceDashboardStatsWidget` integrado ao `Dashboard` com autorização restrita (`finance.view` / `finance_reports.view`).
- [x] Página Filament `IncomeStatementPage` ("DRE Gerencial") com tabela detalhada, filtros dinâmicos de período e unidade, cards de resumo e botões de exportação.
- [x] Classes de Exportação em Excel reutilizáveis (`IncomeStatementExport` e `RevenueByProfessionalExport`) via `maatwebsite/excel`.
- [x] Serviço de Exportação em PDF `FinancialPdfReportService` e template Blade `resources/views/reports/finance/income-statement-pdf.blade.php` via `barryvdh/laravel-dompdf`.
- [x] Testes Feature em `tests/Feature/FinanceReportsTest.php` aprovados (6 testes, 35 asserções).

### [x] F7: Cartão de Benefícios / Clube de Saúde (Cobrança Recorrente e Mensalidades)
- [x] Enums `SubscriptionStatus` (Ativa, Em Atraso, Suspensa, Cancelada, Expirada) e `SubscriptionBillingCycle` (Mensal, Anual).
- [x] Migrations e Models: `BenefitCardSubscription`, Foreign Key `benefit_card_subscription_id` em `receivables`, relacionamentos em `Client`, `BenefitCardPlan` e `Receivable`.
- [x] Trait `hasActiveBenefitCard(): bool` em `Client` para validação imediata de elegibilidade a descontos.
- [x] Serviço `BenefitCardSubscriptionService`:
  - `subscribe`: adesão com número único, emissão do primeiro título e conversão automática de lead.
  - `generateMonthlyReceivables`: faturamento mensal recorrente agendado, idempotente (sem duplicidade no mesmo mês).
  - `checkDelinquencyAndSuspend`: monitoramento diário de atrasos, marcação como `Overdue` e suspensão automática após carência (`Suspended`).
  - `checkAndReactivate`: restauração automática para `Active` na quitação das mensalidades em aberto via `ReceivableService::receive`.
  - `cancel`: cancelamento formal da assinatura e invalidação de mensalidades futuras.
- [x] Aplicação automática de `benefit_card_price` no agendamento (`ReceivableService::createFromAppointment`) para clientes com assinatura ativa.
- [x] Comando Artisan `finance:process-subscriptions` agendado diariamente às 02:00 em `routes/console.php`.
- [x] Filament Resource `BenefitCardSubscriptionResource` com filtros, crachás de status, ações de Reativar e Cancelar, e RelationManager `ReceivablesRelationManager`.
- [x] Testes Feature em `tests/Feature/FinanceBenefitCardSubscriptionTest.php` aprovados (7 testes, 31 asserções).

### [x] F6: Repasse e Comissão de Profissionais (Regime de Caixa)
- [x] Enums `CommissionCalculationType` (Percentual, Valor Fixo), `CommissionEntryStatus` (Pendente, Aprovado, Cancelado), `CommissionSettlementStatus` (Em Apuração, Aprovado, Pago, Cancelado).
- [x] Migrations e Models: `CommissionRule`, `CommissionEntry`, `CommissionSettlement`, e relacionamento em `Professional`.
- [x] Serviço `CommissionService`:
  - `findRule`: hierarquia de especificidade (procedimento específico > tipo de procedimento > convênio > regra padrão).
  - `calculateCommission`: cálculo percentual (com opção de deduzir taxas de maquininha) ou fixo proporcional a recebimentos parciais.
  - `createCommissionEntryForPayment` e `reverseCommissionEntryForPayment`: integrados ao `ReceivableService` no regime de caixa.
  - `createSettlement`, `approveSettlement` (gera conta a pagar `Payable` na categoria de repasses para fornecedor médico) e `cancelSettlement`.
- [x] Filament Resources: `CommissionRuleResource` e `CommissionSettlementResource` com RelationManager de atendimentos apurados.
- [x] Testes Feature em `tests/Feature/FinanceCommissionTest.php` aprovados (7 testes, 38 asserções).

### [x] F5: Convênios — Faturamento, Lotes e Glosas (Controle Interno)
- [x] Enums `InsuranceBatchStatus` e `GlosaStatus`.
- [x] Migrations e Models: `ConvenioPrice` e `InsuranceBatch`, `InsuranceBatchItem`.
- [x] Serviço `InsuranceBatchService`: precificação contratual por convênio, faturamento de guias, cobrança de coparticipação separada no balcão (`-COP`), envio de lote, apontamento de glosas, recursos e conciliação bancária.
- [x] Filament Resources: `ConvenioPriceResource` e `InsuranceBatchResource`.
- [x] Testes Feature em `tests/Feature/FinanceInsuranceBatchTest.php` aprovados (7 testes, 42 asserções).

### [x] F4: Caixa Diário e Balcão de Recepção
- [x] Enums `CashRegisterStatus` e `CashMovementType`.
- [x] Migrations e Models: `CashRegisterSession` e `CashRegisterMovement`.
- [x] Serviço `CashRegisterService`: abertura com troco, conferência cega no fechamento com apuração de sobra/falta, sangrias, suprimentos e reabertura justificada.
- [x] Bloqueio estrito de recebimentos em espécie no balcão com caixa fechado.
- [x] Tela customizada Filament `ReceptionCashierPage` ("Frente de Caixa / Balcão") e ação rápida na tabela de agendamentos.
- [x] Testes Feature em `tests/Feature/FinanceCashRegisterTest.php` aprovados (11 testes, 53 asserções).

### [x] F3: Contas a Pagar e Fluxo de Caixa
- [x] Enums `PayableStatus`, `PayableRecurrence` e `AccountTransferStatus`.
- [x] Migrations e Models: `Payable`, `PayablePayment`, `AccountTransfer`.
- [x] Serviço `PayableService`: parcelamento N parcelas, baixa atômica com débito em conta, estorno, transferências entre contas e recorrência automática.
- [x] Telas Filament: `PayableResource`, `CashFlowPage` (Fluxo de Caixa diário) e `AccountStatementPage` (Extrato de Conta).
- [x] Testes Feature em `tests/Feature/FinancePayablesTest.php` aprovados (10 testes, 48 asserções).

### [x] F2B: Taxa de Sinal de Agendamento
- [x] Configuração no painel (`deposit_enabled`, `deposit_type`, `deposit_value`, `deposit_expiration_minutes`).
- [x] Serviço `DepositService`: cálculo de sinal, expiração automática (`finance:expire-deposits`), política de cancelamento (100% de reembolso $\ge$ 24h, retenção < 24h).
- [x] Exibição transparente no site público e no checkout do agendamento.
- [x] Testes Feature em `tests/Feature/FinanceDepositTest.php` aprovados (9 testes, 56 asserções).

### [x] F2: Contas a Receber e Recebimentos (Núcleo)
- [x] Snapshot financeiro na tabela `appointments` (`price_cents`, `discount_cents`, `final_price_cents`, `payment_status`, `discount_reason`, `discount_by_user_id`).
- [x] Tabelas `receivables` (títulos a receber), `payments` (baixas parciais/totais) e `financial_transactions` (livro-caixa imutável como fonte da verdade).
- [x] Models `Receivable`, `Payment`, `FinancialTransaction` com traits `BelongsToClinicUnit` e casts `MoneyCast`.
- [x] Serviço de domínio `ReceivableService` implementando:
  - Geração de título a partir do agendamento (preço particular vs. convênio, idempotente).
  - Concessão de desconto autorizado com recálculo automático de saldos e motivo.
  - Baixa de recebimento total ou parcial com trava de concorrência (`lockForUpdate`), cálculo de taxa da operadora, crédito no caixa e lançamento no livro-caixa.
  - Estorno de pagamento com reversão de saldos do título e da conta de caixa, e lançamento compensatório de saída.
  - Parcelamento de títulos em N parcelas sem perda de centavos (`allocate`).
- [x] Gatilho automático em `Appointment::saved`: quando o atendimento passa a `Completed`, gera o título a receber automaticamente.
- [x] Resource Filament `ReceivableResource` com filtros por status, vencimento e unidade, e ações modais de Receber, Conceder Desconto, Parcelar e Estornar.
- [x] Aba **Financeiro** no formulário de agendamento (`AppointmentForm`), coluna de pagamento na tabela de agendamentos (`AppointmentsTable`) e RelationManager `ReceivablesRelationManager` na ficha do cliente (`ClientResource`).
- [x] 10 novos testes de Feature em `tests/Feature/FinanceReceivablesTest.php` aprovados (50 asserções).
- [x] Larastan Nível 5 aprovado com 0 erros.

### [x] F1: Cadastros Financeiros
- [x] Migrations e Models: `FinancialCategory`, `PaymentMethod`, `CashAccount`, `Supplier`, `CostCenter`.
- [x] Enums: `PaymentMethodType` (dinheiro, pix, cartões, boleto, convênio) e `CashAccountType` (caixa balcão, conta bancária, maquininha).
- [x] Unidade mandatória em `CashAccount` com trait `BelongsToClinicUnit` e escopo multiunidade.
- [x] Policies com validação de permissões RBAC (`finance.view`, `finance.create`, `finance.edit`, `finance.delete`) e isolamento por unidade.
- [x] 5 Filament Resources completos (Forms, Tables e Pages):
  - `FinancialCategoryResource` (Plano de Contas com hierarquia pai/filhos)
  - `PaymentMethodResource` (Formas de Pagamento com taxas % e prazos de compensação)
  - `CashAccountResource` (Caixas físicos e Contas Bancárias por unidade com saldo em centavos via `MoneyCast`)
  - `SupplierResource` (Fornecedores gerais ou por unidade)
  - `CostCenterResource` (Centros de custo com códigos)
- [x] Seeder `FinancialCadastresSeeder` integrado ao `DatabaseSeeder` com plano de contas inicial e contas padrão por unidade.
- [x] Testes Feature em `tests/Feature/FinanceCadastresTest.php` aprovados (18 asserções).
- [x] Análise estática Larastan aprovada com 0 erros.

### [x] F0: Fundação do Módulo Financeiro
- [x] `App\Support\Money` (centavos, parse pt_BR, percentual, rateio) e `App\Support\MoneyCast`.
- [x] Enums `TransactionType`, `PaymentStatus` e `ReceivableStatus`.
- [x] Permissões `finance.*`, `receivables.*`, `payables.*`, `cash_register.*`, `commissions.*` e `finance_reports.view` (`App\Support\FinancePermissions`, `RbacSeeder` e migration).
- [x] Perfil **Financeiro**; recepção com permissões de recebimento e caixa.
- [x] `users.clinic_unit_id` (migration com backfill para a unidade sede), seleção no `UserResource` e trait `BelongsToClinicUnit` (escopo global).
- [x] Grupo de navegação **Financeiro** no painel.
- [x] Pacotes `barryvdh/laravel-dompdf` e `maatwebsite/excel` instalados.
- [x] Testes: `tests/Unit/MoneyTest.php` e `tests/Feature/FinanceFoundationTest.php`.
