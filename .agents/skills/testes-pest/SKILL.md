---
name: testes-pest
description: >-
  Diretrizes de testes automatizados com Pest no Laravel 13, cobrindo regras de negócio críticas, políticas de acesso e concorrência na agenda.
---

# Skill: Testes Automatizados com Pest

## Objetivo
Garantir cobertura e estabilidade nas funcionalidades vitais da aplicação.

## Escopo Obrigatório de Testes
1. **Políticas de Acesso (Policies):**
   - 100% de cobertura nos fluxos de permissão (`admin` vs `editor` vs visitantes).
2. **Roteamento e Slugs:**
   - Testar resolução de caminhos, rejeição de duplicatas e redirecionamentos 301.
3. **Concorrência na Agenda:**
   - Testar tentativas simultâneas de reserva no mesmo horário garantindo que apenas uma seja confirmada.
4. **Proteção Contra Spam:**
   - Testar comportamento de formulários com Turnstile e honeypot.
