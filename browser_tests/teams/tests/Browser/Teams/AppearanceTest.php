<?php

use App\Models\User;

use function Pest\Laravel\actingAs;

test('user can switch theme from the user menu', function () {
    actingAs(User::factory()->create());

    visit(route('dashboard'))
        ->click('@sidebar-menu-button')
        ->click('[aria-label="Dark"]:visible')
        ->assertScript('document.documentElement.classList.contains("dark")', true)
        ->assertVisible('@logout-button')
        ->click('[aria-label="Light"]:visible')
        ->assertScript('document.documentElement.classList.contains("dark")', false)
        ->assertNoConsoleLogs()
        ->assertNoJavaScriptErrors();
});
