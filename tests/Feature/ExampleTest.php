<?php

test('admin dashboard redirects guests to login', function () {
    $response = $this->get('/admin/dashboard');

    $response->assertRedirect('/admin/login');
});
