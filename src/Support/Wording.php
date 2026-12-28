<?php

declare(strict_types=1);

namespace Obelaw\Twist\Support;

use Closure;
use Illuminate\Support\Facades\Lang;

/**
 * Screen text that another package may put in the words of an industry.
 *
 * A package replaces some lines of a module's translation group with replace(), usually through its layer
 * (see LayerRegistry); lines it does not have, or not in the current language, stay as the module wrote them.
 * The application's translator applies this to every module, so new code can simply use __().
 */
final class Wording
{
    /** @var array<string, array<string, Closure(): bool>> */
    private static array $replacements = [];

    /**
     * @param  string  $group  Group to reword, such as "twist-purchase::purchase"
     * @param  string  $with  Group with the same keys for the lines that differ
     * @param  Closure(): bool  $when  Asked at each use, because one server runs workspaces of several industries
     */
    public static function replace(string $group, string $with, Closure $when): void
    {
        self::$replacements[$group][$with] = $when;
    }

    /**
     * @param  array<string, mixed>  $replace
     */
    public static function get(string $key, array $replace = []): string
    {
        return (string) __(self::replacementFor($key) ?? $key, $replace);
    }

    /**
     * The key that words this line for the current workspace, when there is one.
     */
    public static function replacementFor(string $key, ?string $locale = null): ?string
    {
        [$group, $line] = explode('.', $key, 2) + [1 => ''];

        foreach (self::$replacements[$group] ?? [] as $with => $when) {
            if ($line !== '' && Lang::has("{$with}.{$line}", $locale, false) && $when()) {
                return "{$with}.{$line}";
            }
        }

        return null;
    }

    public static function reset(): void
    {
        self::$replacements = [];
    }
}
