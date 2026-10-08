---
name: hostgator-compartilhada
description: >-
  Boas práticas de configuração e restrições para deploy e execução na hospedagem compartilhada HostGator Turbo.
---

# Skill: HostGator Turbo Compartilhada

## Objetivo
Garantir que a aplicação execute com máxima estabilidade, segurança e performance no ambiente compartilhado cPanel da HostGator Turbo.

## Restrições e Padrões
1. **Estrutura de Pastas:**
   - Código central (app, vendor, bootstrap, config, database) em pasta isolada fora da raiz pública: `~/clinicabase`.
   - Arquivos públicos expostos em `~/public_html`.
   - Configuração de `->usePublicPath()` no bootstrap da aplicação.
2. **Assets Front-end:**
   - Node.js não roda no servidor. Todos os assets devem ser previamente compilados (`npm run build`) e sincronizados em `public_html/build`.
3. **Filas e Agendador:**
   - `QUEUE_CONNECTION=database` com cron cPanel rodando `queue:work --stop-when-empty` periodicamente.
   - Tarefa cron executando `schedule:run` a cada minuto.
4. **Sem Dependência de Daemons:**
   - Não utilizar supervisor, Redis ou websockets contínuos.
