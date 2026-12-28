<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Lang;
use Obelaw\Twist\Support\Wording;

beforeEach(function (): void {
    Lang::addLines(['screen.item' => 'Item', 'screen.add' => 'Add :count items', 'screen.vendor' => 'Supplier'], 'en', 'module');
    Lang::addLines(['screen.item' => 'صنف'], 'ar', 'module');
    Lang::addLines(['screen.item' => 'Material', 'screen.add' => 'Add :count materials'], 'en', 'industry');
});

afterEach(fn () => Wording::reset());

it('reads the module text when nothing replaces it', function (): void {
    expect(Wording::get('module::screen.item'))->toBe('Item')
        ->and(Wording::get('module::screen.add', ['count' => 2]))->toBe('Add 2 items')
        ->and(Wording::get('A plain sentence.'))->toBe('A plain sentence.');
});

it('replaces only the lines the other group has', function (): void {
    Wording::replace('module::screen', with: 'industry::screen', when: fn (): bool => true);

    expect(Wording::get('module::screen.item'))->toBe('Material')
        ->and(Wording::get('module::screen.add', ['count' => 2]))->toBe('Add 2 materials')
        ->and(Wording::get('module::screen.vendor'))->toBe('Supplier');
});

it('keeps the current language when the replacement is not translated', function (): void {
    Wording::replace('module::screen', with: 'industry::screen', when: fn (): bool => true);
    app()->setLocale('ar');

    expect(Wording::get('module::screen.item'))->toBe('صنف');
});

it('asks at each use whether the workspace is of that industry', function (): void {
    $perfume = false;
    Wording::replace('module::screen', with: 'industry::screen', when: function () use (&$perfume): bool {
        return $perfume;
    });

    expect(Wording::get('module::screen.item'))->toBe('Item');
    $perfume = true;
    expect(Wording::get('module::screen.item'))->toBe('Material');
    $perfume = false;
    expect(Wording::get('module::screen.item'))->toBe('Item');
});
