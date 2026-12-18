<?php

declare(strict_types=1);

namespace Clesson\SilverStripeCodeGuard\Check;

/**
 * Contract for every check that CodeGuard can run against a project.
 *
 * @package Clesson\SilverStripeCodeGuard
 * @subpackage Check
 */
interface QualityCheckInterface
{
    /**
     * Returns the human-readable name of the check for reports.
     */
    public function getName(): string;

    /**
     * Returns the group that selects the check with the --group option.
     */
    public function getGroup(): CheckGroup;

    /** @return list<CheckResult> */
    public function run(CheckContext $context): array;
}
