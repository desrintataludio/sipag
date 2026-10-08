<?php

test('the home page redirects to the catalog', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('products.index'));
});
