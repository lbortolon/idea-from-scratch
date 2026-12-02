<?php

declare(strict_types=1);

it('shows the home page', function () {
    visit('/')
        ->assertSee('Laravel')
        ->assertNoJavaScriptErrors();
});
