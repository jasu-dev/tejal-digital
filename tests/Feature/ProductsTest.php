<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('showcases every product on the home and products pages', function (string $path) {
    $response = $this->get($path)->assertOk();

    foreach (config('products.items') as $key => $product) {
        $response->assertSee($product['name'])->assertSee(route('products.' . $key), false);
        $this->get(route('products.' . $key))->assertOk();
    }
})->with(['/', '/products']);

it('shows both Sanchay Card apps as mobile app projects', function (string $key) {
    $app = config("products.apps.{$key}");

    $this->get('/portfolio')->assertOk()
        ->assertSee('Mobile Application Development')
        ->assertSee(route($app['route']), false);

    $this->get(route($app['route']))->assertOk()
        ->assertSee($app['name'])
        ->assertSee('href="' . $app['play_store'] . '"', false)
        ->assertSee('href="' . $app['app_store'] . '"', false);
})->with(['customer', 'staff']);

it('has every product image on disk', function () {
    $images = [];
    $config = config("products");
    array_walk_recursive($config, function ($value) use (&$images) {
        if (is_string($value) && str_starts_with($value, 'assets/')) {
            $images[] = $value;
        }
    });

    expect($images)->not->toBeEmpty();
    foreach ($images as $image) {
        expect(is_file(public_path($image)))->toBeTrue($image);
    }
});

it('lists petrol pumps as an industry on the home page', function () {
    $this->get('/')->assertOk()->assertSee('Petrol Pumps & Fuel Stations');
});
