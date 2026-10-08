<?php

declare(strict_types=1);

test('a página inicial do site responde com status 200', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});
