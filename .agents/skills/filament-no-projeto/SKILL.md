---
name: filament-no-projeto
description: >-
  Diretrizes de arquitetura, padrões de Resources, Forms, Tables e Policies para o painel Filament no Clínica Base.
---

# Skill: Filament no Clínica Base

## Objetivo
Garantir padronização, manutenibilidade e uso correto das APIs oficiais do Filament instalado no projeto.

## Diretrizes
1. **Inspeção de Versão:**
   - Verificar a versão exata instalada via `composer show filament/filament`.
   - Consultar contratos e classes base em `vendor/filament/**`.
2. **Padrão de Resources:**
   - Cada Resource deve possuir sua respectiva `Policy` registrada.
   - Campos de formulário devem possuir validações explícitas (`required`, `maxLength`, `unique`).
   - Slugs editáveis com regras contra slugs reservados (`admin`, `livewire`, `storage`, `build`, `api`).
3. **Campos Sensíveis e Segurança:**
   - Chaves secretas (como do Turnstile) devem ser tratadas com campos do tipo senha/hidden e nunca reexibidas em texto plano.
   - Upload de imagens deve validar tipos MIME (`webp`, `png`, `jpeg`) e limites de tamanho.
