# Registro de Decisões de Arquitetura (ADR) — Clínica Base

| ID | Decisão | Justificativa |
|---|---|---|
| D-01 | Assets compilados na máquina de desenvolvimento (`npm run build`) | Servidor compartilhado não possui Node.js |
| D-02 | `vendor/` versionado apenas para deploy (não no git principal) | Evita dependência de execução do Composer em servidores com restrição |
| D-03 | Estrutura HostGator: `~/clinicabase` (app) e `~/public_html` (público) com `->usePublicPath()` | Garante segurança absoluta de arquivos de código e `.env` |
| D-04 | Banco de dados `clinicabase` em MariaDB/MySQL | Compatibilidade com ambiente local e de produção |
| D-05 | Fila e agendador via `database` e tarefas agendadas cPanel (`schedule:run`) | Hospedagem compartilhada sem supervisor/daemons |
| D-06 | Sessão e cache em `database` / `file` | Ausência de Redis no plano compartilhado |
| D-07 | Autorização com Enum `UserRole` (admin, editor) + Policies | Arquitetura de cliente único sem sobrecarga de pacotes pesados |
| D-08 | Slugs e URLs dinâmicas gerenciadas via banco (`slugs` e `redirects` 301) | Flexibilidade total para SEO e edição pelo painel |
| D-09 | Imagens gerenciadas via Filament FileUpload + GD | Processamento leve e nativo |
| D-10 | Localização `pt_BR`, timezone `America/Sao_Paulo` | Padrão brasileiro |
| D-11 | Monólito modular enxuto organizado por domínio em `app/` | Código direto, legível e manutenível |
| D-12 | `AGENTE.md` exclusivo e limpo em `clinicabase/` | Governança livre de resíduos legados |
| D-13 | Agendamento online com agenda em tempo real no painel | Atendimento com regras semanais, exceções e concorrência segura |
| D-14 | Node 24 LTS instalado localmente no macOS | Suporte moderno a Vite + Tailwind sem impacto no servidor |
| D-15 | Cloudflare Turnstile com chaves configuradas via painel | Proteção contra spam de ponta sem atritos ao usuário |
| D-16 | Repositório 100% local com checagens via script `composer qa` | Sem dependência de serviços externos |
| D-17 | Cancelamento da geração obrigatória de arquivos ZIP de atualização | Atualizações gerenciadas via controle de versão e deploy direto |
| D-18 | Substituição de Parceiros por Convênios com suporte a modalidades e coparticipação | Unifica gestão de planos de saúde, agendamento online com filtro por convênio credenciado, modalidade Both/Particular/Convenio e bloqueio pessimista cruzado |
| D-19 | Valores financeiros em centavos inteiros (`Money` + `MoneyCast`) | Evita erros de arredondamento de ponto flutuante e `decimal` em somas e rateios |
| D-20 | Lançamento financeiro guarda snapshot do valor cobrado | Alterar a tabela de preços não reescreve o histórico |
| D-21 | Livro-caixa imutável: correção por estorno ou ajuste, nunca por edição | Rastreabilidade e auditoria financeira |
| D-22 | Dados financeiros isolados por unidade (`clinic_unit_id` + escopo `BelongsToClinicUnit`); usuário pertence a uma única unidade, só o Superadministrador acessa todas | Caixas separados por unidade; sem unidade, sem acesso ao financeiro |
| D-23 | Sem gateway de pagamento online e sem emissão de nota fiscal | Decisão do cliente; recebimentos conferidos e baixados manualmente |
| D-24 | Comissão de profissionais em regime de caixa (percentual ou valor fixo por atendimento) | Comissão só é devida quando o paciente paga; estorno reverte |
| D-25 | Convênios com controle interno de lotes e glosas, sem XML TISS | Escopo enxuto; envio à operadora segue o fluxo atual da clínica |
| D-26 | Sinal de agendamento opcional, apenas particular, prazo de 24 h, reembolso de 100% com 24 h ou mais de antecedência | Regras definidas pelo cliente; textos exibidos no site com aceite registrado |
| D-27 | Pacotes `barryvdh/laravel-dompdf` e `maatwebsite/excel` para PDF/Excel | Reutilizados no módulo Relatórios; compatíveis com PHP 8.4+ e extensões `gd`, `zip`, `mbstring` da hospedagem |
| D-28 | Trilha de auditoria financeira imutável (`financial_audit_logs`) e conformidade LGPD/CFM em recibos e cobranças | Eventos financeiros gravam operador, unidade, estado anterior/posterior e `ip_hash` (SHA-256), bloqueando alterações/exclusões; recibos mascaram CPF (`***.456.789-**`) e avisos de cobrança via `wa.me` / fila `database` não expõem dados clínicos |
