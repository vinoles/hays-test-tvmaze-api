<?php

test('redirects the home page to the API documentation', function () {
    $this->get('/')
        ->assertRedirectToRoute('scramble.docs.ui');
});
