---
name: verificacao-de-fatos
description: >-
  Protocolo estrito de verificação de evidências para prevenir alucinações de classes, métodos, pacotes, versões ou configurações no projeto Clínica Base.
---

# Skill: Verificação de Fatos e Evidências

## Objetivo
Impedir que o agente assuma ou invente nomes de métodos, APIs, contratos ou opções de linha de comando. Toda afirmação técnica deve ser embasada em evidência inspecionada.

## Protocolo Obrigatório
1. **Pacotes e Dependências:**
   - Conferir se o pacote existe e versões compatíveis com: `composer show <vendor/package> --all` ou `composer require <pacote> --dry-run`.
2. **Métodos e Classes do Laravel:**
   - Inspecionar a existência real em `vendor/laravel/framework/src/Illuminate/...`.
   - Inspecionar comandos e opções reais com: `php artisan <comando> --help`.
3. **APIs e Componentes do Filament:**
   - Inspecionar a assinatura dos métodos em `vendor/filament/...`. Nunca reutilizar assinaturas de versões legadas de memória.
4. **Rotas e Models:**
   - Listar rotas ativas com `php artisan route:list`.
   - Checar colunas do banco através de migrations ou `php artisan model:show <Model>`.
5. **Relato de Progresso:**
   - Apresentar o comando executado ou o arquivo inspecionado como evidência antes de concluir a etapa.
