<?php

use App\Models\User;

use function Pest\Laravel\actingAs;

test('guests are redirected to the login page', function () {
    visit('/settings/profile')
        ->assertPathIs('/login')
        ->assertSee('Log in to your account')
        ->assertSee('Enter your email and password below to log in')
        ->assertNoConsoleLogs()
        ->assertNoJavaScriptErrors();
});

test('authenticated users can visit the dashboard', function () {
    actingAs(User::factory()->create());

    visit(route('dashboard'))
        ->assertPathEndsWith('/dashboard')
        ->assertNoConsoleLogs()
        ->assertNoJavaScriptErrors();
});

test('authenticated users can toggle the sidebar on mobile', function () {
    actingAs(User::factory()->create());

    $sidebar = '[data-sidebar="sidebar"][data-mobile="true"], [data-flux-sidebar]:not([data-flux-sidebar-collapsed-mobile])';

    $page = visit(route('dashboard'))->on()->mobile()
        ->click('[data-sidebar="trigger"], [data-flux-sidebar-toggle]')
        ->assertVisible($sidebar);

    // The UI SDK sheet covers the center of its backdrop, so close it with Escape instead.
    if ($page->script('document.querySelector(\'[data-slot="dialog-backdrop"]\') !== null')) {
        $page->keys($sidebar, 'Escape');
    } else {
        $page->click('[data-slot="sheet-overlay"], [data-flux-sidebar-backdrop], button[aria-label="Close"]');
    }

    $page->assertMissing($sidebar)
        ->assertNoConsoleLogs()
        ->assertNoJavaScriptErrors();
});
