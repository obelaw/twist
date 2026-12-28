<?php

declare(strict_types=1);

namespace Obelaw\Twist\Layers\Contracts;

/**
 * A layer that puts screens of the modules in the words of its industry.
 */
interface RewordsModules extends Layer
{
    /**
     * Translation group of a module => group with the same keys for the lines that differ, such as
     * "twist-sales::sales" => "obelaw-blend::sales". Lines it leaves out stay as the module wrote them.
     *
     * @return array<string, string>
     */
    public function wording(): array;
}
