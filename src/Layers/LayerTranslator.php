<?php

declare(strict_types=1);

namespace Obelaw\Twist\Layers;

use Illuminate\Translation\Translator;
use Obelaw\Twist\Support\Wording;

/**
 * Laravel's translator, which first asks whether the workspace's layer words a line differently. Any module
 * that keeps its text in language files can be reworded this way, without knowing about layers.
 */
final class LayerTranslator extends Translator
{
    public static function from(Translator $translator): self
    {
        $new = new self($translator->getLoader(), $translator->getLocale());
        $new->setFallback($translator->getFallback());

        return $new;
    }

    public function get($key, array $replace = [], $locale = null, $fallback = true)
    {
        $with = is_string($key) ? Wording::replacementFor($key, $locale) : null;
        if ($with === null) {
            return parent::get($key, $replace, $locale, $fallback);
        }

        $line = parent::get($with, $replace, $locale, false);

        // A list of lines, such as the options of a select: the layer may word only some of them
        return is_array($line)
            ? array_replace_recursive((array) parent::get($key, $replace, $locale, $fallback), $line)
            : $line;
    }
}
