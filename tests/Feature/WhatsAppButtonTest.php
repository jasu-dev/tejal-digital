<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows a WhatsApp button beside every contact button', function () {
    $pages = collect(app('router')->getRoutes()->getRoutesByMethod()['GET'])
        ->filter(fn ($route) => $route->getName()
            && ! str_contains($route->uri(), '{')
            && preg_match('/^(home|about|contact|portfolio|services|products|locations)/', $route->getName()));

    expect($pages)->not->toBeEmpty();

    foreach ($pages as $route) {
        $dom = new DOMDocument();
        @$dom->loadHTML('<?xml encoding="utf-8"?>' . $this->get('/' . ltrim($route->uri(), '/'))->assertOk()->getContent());

        foreach ((new DOMXPath($dom))->query('//main//a[.//button]') as $link) {
            if ($link->getAttribute('href') !== route('contact')) {
                continue;
            }

            $row = $dom->saveHTML($link->parentNode);
            expect(str_contains($row, 'https://wa.me/'))->toBeTrue("No WhatsApp button beside \"" . trim($link->textContent) . "\" on /{$route->uri()}");
        }
    }
});

it('opens WhatsApp with a message about the page', function () {
    $this->get('/services/mobile-app-development')->assertOk()
        ->assertSee('?text=' . rawurlencode("Hi, I'm interested in mobile app development. Can we discuss?"), false);
});
