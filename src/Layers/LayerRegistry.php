<?php

declare(strict_types=1);

namespace Obelaw\Twist\Layers;

use Obelaw\Twist\Layers\Contracts\Layer;
use Obelaw\Twist\Layers\Contracts\RewordsModules;
use Obelaw\Twist\Support\Wording;

/**
 * The layers installed on this server. A layer's package registers it from its provider's register():
 *
 *     $this->callAfterResolving(LayerRegistry::class, fn (LayerRegistry $layers) => $layers->register(new MyLayer));
 */
final class LayerRegistry
{
    /** @var array<string, Layer> */
    private array $layers = [];

    public function register(Layer $layer): void
    {
        $this->layers[$layer->key()] = $layer;

        if ($layer instanceof RewordsModules) {
            foreach ($layer->wording() as $group => $with) {
                Wording::replace($group, with: $with, when: $layer->isActive(...));
            }
        }
    }

    /**
     * @return array<string, Layer>
     */
    public function all(): array
    {
        return $this->layers;
    }

    public function find(string $key): ?Layer
    {
        return $this->layers[$key] ?? null;
    }

    /**
     * The layer of the current workspace, or null when it is a general one.
     */
    public function current(): ?Layer
    {
        foreach ($this->layers as $layer) {
            if ($layer->isActive()) {
                return $layer;
            }
        }

        return null;
    }
}
