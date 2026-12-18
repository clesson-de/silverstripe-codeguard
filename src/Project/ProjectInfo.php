<?php

declare(strict_types=1);

namespace Clesson\SilverStripeCodeGuard\Project;

/**
 * Describes the inspected project.
 *
 * @package Clesson\SilverStripeCodeGuard
 * @subpackage Project
 */
final readonly class ProjectInfo
{
    /**
     * @param string|null $type "module", "application" or null when it could not be determined
     * @param string|null $name Composer package name
     * @param string|null $silverstripeVersion Declared version constraint of the framework or recipe
     */
    public function __construct(
        public ?string $type,
        public ?string $name,
        public ?string $silverstripeVersion,
    ) {
    }
}
