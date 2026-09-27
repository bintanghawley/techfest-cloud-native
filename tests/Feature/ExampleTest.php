<?php

test('the home page redirects to the registry', function () {
    $this->get('/')->assertRedirect(route('projects.index'));
});
