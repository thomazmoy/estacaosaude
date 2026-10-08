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
