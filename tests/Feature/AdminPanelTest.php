<?php

test('visitante não autenticado é redirecionado para a tela de login do painel', function () {
    $response = $this->get('/admin');

    $response->assertRedirect('/admin/login');
});

test('página de login do painel administrativo carrega com sucesso', function () {
    $response = $this->get('/admin/login');

    $response->assertSuccessful();
});
