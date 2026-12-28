<?php

declare(strict_types=1);

namespace Obelaw\Twist\Layers\Contracts;

/**
 * A product for one industry, laid over the shared modules of a workspace.
 *
 * A layer implements this, and one more contract of this namespace for each thing it changes. The modules
 * never know which layers exist.
 */
interface Layer
{
    /**
     * The module that marks a workspace as this industry's, such as "blend".
     */
    public function key(): string;

    /**
     * Shared modules it does not work without.
     *
     * @return list<string>
     */
    public function requires(): array;

    /**
     * Shared modules it also adapts when they are on.
     *
     * @return list<string>
     */
    public function optional(): array;

    /**
     * Whether it applies to the current workspace. Asked at each use, because one server runs workspaces of
     * several industries, so keep the answer cheap.
     */
    public function isActive(): bool;
}
