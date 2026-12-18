<?php

declare(strict_types=1);

namespace Clesson\SilverStripeCodeGuard\Check;

use Clesson\SilverStripeCodeGuard\Project\ProjectInfo;

/**
 * Carries everything a check needs to know about the inspected project.
 *
 * @package Clesson\SilverStripeCodeGuard
 * @subpackage Check
 */
final readonly class CheckContext
{
    /**
     * @param string $projectPath Directory to inspect, either the project or a snapshot of its Git index
     * @param array<string, mixed> $configuration Parsed .codeguard.yml plus the runtime values of the command
     * @param ProjectInfo $project Detected project metadata
     */
    public function __construct(
        public string $projectPath,
        public array $configuration,
        public ProjectInfo $project,
    ) {
    }

    /**
     * Returns the settings below checks.<key>, or an empty array when there are none.
     *
     * @return array<string, mixed>
     */
    public function checkConfiguration(string $key): array
    {
        $value = $this->configuration['checks'][$key] ?? [];

        return is_array($value) ? $value : [];
    }

    /**
     * Tells whether a check may run; checks are enabled unless the configuration disables them.
     */
    public function isEnabled(string $key): bool
    {
        return ($this->checkConfiguration($key)['enabled'] ?? true) !== false;
    }
}
