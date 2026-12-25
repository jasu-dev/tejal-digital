<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;

uses(RefreshDatabase::class);

it('uses the same one-open-at-a-time FAQ design on every page', function () {
    $pages = collect(Route::getRoutes()->getRoutesByName())
        ->filter(fn($route, $name) => preg_match('/^(home|contact|(services|products|locations)\..+|portfolio\..+)$/', $name)
            && in_array('GET', $route->methods()))
        ->except(['services.index', 'products.index', 'portfolio.sanchay-card-app', 'portfolio.sanchay-card-staff-app']);

    expect($pages)->not->toBeEmpty();

    foreach ($pages as $name => $route) {
        $html = $this->get('/' . ltrim($route->uri(), '/'))->assertOk()->getContent();
        $total = substr_count($html, '<details');

        expect($total)->toBeGreaterThan(2, "{$name} has no FAQs")
            ->and(substr_count($html, '<details name="faqs"'))->toBe($total, "{$name} has FAQs in another design")
            ->and(preg_match_all('/<details name="faqs"[^>]*\sopen\s*>/', $html))->toBe(1, "{$name} should start with one open FAQ")
            ->and($html)->not->toContain('Q.</span>');
    }
});
