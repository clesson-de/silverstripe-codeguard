<?php

declare(strict_types=1);

namespace Clesson\SilverStripeCodeGuard\Support;

use Symfony\Component\Process\ExecutableFinder;

/**
 * Finds the binaries of external tools.
 *
 * @package Clesson\SilverStripeCodeGuard
 * @subpackage Support
 */
final class ExecutableLocator
{
    /**
     * Returns the path of a binary, preferring vendor/bin of the project over the system path.
     */
    public function find(string $name, string $projectPath): ?string
    {
        $local = $projectPath . '/vendor/bin/' . $name;
        if (is_file($local) && is_executable($local)) {
            return $local;
        }

        return (new ExecutableFinder())->find($name);
    }
}
