<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders the mobile app development page', function () {
    $this->get('/services/mobile-app-development')
        ->assertOk()
        ->assertSee('"@type":"FAQPage"', false)
        ->assertSeeInOrder(['Technologies We Use for', 'Flutter', 'React Native', 'MongoDB'], false)
        ->assertSee(['Android App on Google Play', 'iOS App on the App Store']);
});

it('lists mobile app development first and as popular', function (string $path) {
    $this->get($path)->assertOk()->assertSeeInOrder([
        'Most Popular',
        'Mobile Application Development',
        'Custom Website Development (Laravel)',
    ]);
})->with(['/', '/services']);

it('offers mobile app development first in the contact form', function () {
    expect(config('staticdata.services')[0])->toBe('Mobile Application Development');

    $this->get('/contact')->assertOk()->assertSee('<option value="Mobile Application Development"', false);
});

it('no longer offers website speed and security optimization', function (string $path) {
    $this->get($path)->assertOk()
        ->assertDontSee('Website Speed & Security Optimization', false)
        ->assertDontSee('Website Speed &amp; Security Optimization', false);
})->with(['/', '/services', '/contact']);
