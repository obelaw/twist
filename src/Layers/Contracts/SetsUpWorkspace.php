<?php

declare(strict_types=1);

namespace Obelaw\Twist\Layers\Contracts;

use Closure;

/**
 * A layer that prepares a new workspace for its industry, such as its accounts and warehouses.
 */
interface SetsUpWorkspace extends Layer
{
    /**
     * Step name => what it does. The host app runs the steps inside the workspace, in this order, once the
     * layer's module is ready, and again whenever a module the layer uses is added. One that fails does not
     * stop the others.
     *
     * Each takes the language for the names it creates, and returns what it added. It must be safe to run
     * again: it adds what is missing and leaves what the workspace already has.
     *
     * @return array<string, Closure(string $locale): list<string>>
     */
    public function setupSteps(): array;
}
