<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders the Bikaner page with its SEO essentials', function () {
    $response = $this->get('/website-development-company-in-bikaner')->assertOk();

    $response->assertSee('<title>Website Development Company in Bikaner | Tejal Digital</title>', false)
        ->assertSee('<h1', false)
        ->assertSee('"@type":"FAQPage"', false)
        ->assertSee('"@type":"BreadcrumbList"', false)
        ->assertSee('Do you have an office in Bikaner?');

    expect(substr_count($response->getContent(), '<h1'))->toBe(1);
});

it('links the Bikaner page from the footer, Lucknow page and sitemap', function () {
    $url = route('locations.bikaner');

    $this->get('/')->assertSee($url, false);
    $this->get(route('locations.lucknow'))->assertSee($url, false);

    expect(file_get_contents(public_path('sitemap.xml')))
        ->toContain('https://tejaldigital.in/website-development-company-in-bikaner');
});

it('only links to live pages from the Bikaner page', function () {
    $html = $this->get(route('locations.bikaner'))->getContent();
    preg_match_all('~href="' . preg_quote(url('/'), '~') . '(/[^"#?]*)?"~', $html, $m);

    $paths = array_filter(array_unique($m[1]), fn ($path) => ! preg_match('#^/(assets|build)/|\.(ico|png|svg|css|js)$#', $path));

    expect($paths)->not->toBeEmpty();
    foreach ($paths as $path) {
        $this->get($path ?: '/')->assertOk();
    }
});
