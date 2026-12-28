<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Lang;
use Obelaw\Twist\Layers\Contracts\Layer;
use Obelaw\Twist\Layers\Contracts\RewordsModules;
use Obelaw\Twist\Layers\LayerRegistry;
use Obelaw\Twist\Support\Wording;

beforeEach(function (): void {
    Wording::reset();
    Lang::addLines(['screen.item' => 'Item', 'screen.add' => 'Add :count items', 'screen.left' => '{1} One item|[2,*] :count items', 'screen.types' => ['a' => 'Bulk', 'b' => 'Pick']], 'en', 'module');
    Lang::addLines(['screen.item' => 'صنف'], 'ar', 'module');
    foreach (['perfume' => 'Material', 'gym' => 'Supplement'] as $industry => $word) {
        Lang::addLines(['screen.item' => $word, 'screen.add' => "Add :count {$word}", 'screen.left' => "{1} One {$word}|[2,*] :count {$word}", 'screen.types' => ['a' => "{$word} store"]], 'en', $industry);
    }

    $this->workspace = null;
    $this->layer = fn (string $key): Layer => new class($key, fn (): bool => $this->workspace === $key) implements RewordsModules
    {
        public function __construct(private string $key, private Closure $active) {}

        public function key(): string
        {
            return $this->key;
        }

        public function requires(): array
        {
            return ['sales'];
        }

        public function optional(): array
        {
            return [];
        }

        public function isActive(): bool
        {
            return ($this->active)();
        }

        public function wording(): array
        {
            return ['module::screen' => "{$this->key}::screen"];
        }
    };
    $this->layers = new LayerRegistry;
    $this->layers->register(($this->layer)('perfume'));
    $this->layers->register(($this->layer)('gym'));
});

afterEach(fn () => Wording::reset());

it('words the plain text of a module for the workspace of each layer', function (): void {
    foreach (['perfume' => 'Material', 'gym' => 'Supplement', 'general' => 'Item', 'perfume again' => 'Material'] as $workspace => $word) {
        $this->workspace = strtok($workspace, ' ');

        expect(__('module::screen.item'))->toBe($word)
            ->and(Lang::get('module::screen.item'))->toBe($word)
            ->and(Wording::get('module::screen.item'))->toBe($word);
    }
});

it('keeps values, counts and lists of lines working', function (): void {
    $this->workspace = 'perfume';

    expect(__('module::screen.add', ['count' => 2]))->toBe('Add 2 Material')
        ->and(trans_choice('module::screen.left', 3))->toBe('3 Material')
        ->and(__('module::screen.types'))->toBe(['a' => 'Material store', 'b' => 'Pick']);
});

it('keeps the current language, and one asked for, when the layer has no line in it', function (): void {
    $this->workspace = 'perfume';

    expect(__('module::screen.item', [], 'ar'))->toBe('صنف');
    app()->setLocale('ar');
    expect(__('module::screen.item'))->toBe('صنف')
        ->and(__('module::screen.item', [], 'en'))->toBe('Material');
});

it('leaves the rest of the application text alone', function (): void {
    $this->workspace = 'perfume';

    expect(__('A plain sentence.'))->toBe('A plain sentence.')
        ->and(__('validation.required', ['attribute' => 'name']))->toBe('The name field is required.')
        ->and(__('module::screen.missing'))->toBe('module::screen.missing')
        ->and(__(null))->toBeNull();
});

it('knows the layer of the current workspace', function (): void {
    expect($this->layers->current())->toBeNull();
    $this->workspace = 'gym';
    expect($this->layers->current()?->key())->toBe('gym')
        ->and($this->layers->find('perfume')?->requires())->toBe(['sales'])
        ->and(array_keys($this->layers->all()))->toBe(['perfume', 'gym']);
});
