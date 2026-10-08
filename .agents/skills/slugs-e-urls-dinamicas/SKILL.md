---
name: slugs-e-urls-dinamicas
description: >-
  Regras de roteamento dinâmico, gestão de slugs no painel administrativo e preservação de SEO com redirecionamentos 301.
---

# Skill: Slugs e URLs Dinâmicas

## Objetivo
Permitir que todas as páginas, especialidades, exames e posts tenham seus caminhos/slugs definidos pelo painel, sem quebrar o cache de rotas do Laravel (`route:cache`).

## Padrão Técnico
1. **Roteamento Central:**
   - Uma única rota catch-all no final de `routes/web.php`: `Route::get('{path}', ...)->where('path', '.*')`.
2. **Resolução em Banco:**
   - Tabela `slugs`: mapeamento polimórfico de `path` único para o model correspondente.
   - Tabela `redirects`: armazena histórico de alterações de slug e emite resposta HTTP 301 (Moved Permanently).
3. **Slugs Reservados:**
   - Bloquear permanentemente o cadastro de slugs como: `admin`, `livewire`, `storage`, `build`, `up`, `api`, `login`, `logout`.
