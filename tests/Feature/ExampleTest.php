<?php

test('the root redirects guests to the administrative login', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('filament.admin.auth.login', absolute: false));
});
