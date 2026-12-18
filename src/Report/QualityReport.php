<?php

declare(strict_types=1);

namespace Clesson\SilverStripeCodeGuard\Report;

use Clesson\SilverStripeCodeGuard\Check\CheckResult;
use Clesson\SilverStripeCodeGuard\Check\CheckStatus;
use Clesson\SilverStripeCodeGuard\Check\Severity;

/**
 * Combines the results of a run with the project details and evaluates the quality gate.
 *
 * @package Clesson\SilverStripeCodeGuard
 * @subpackage Report
 */
final readonly class QualityReport
{
    /** @param list<CheckResult> $results */
    public function __construct(
        public string $projectPath,
        public ?string $projectName,
        public ?string $projectType,
        public array $results,
        public string $scope = 'working tree',
    ) {
    }

    /**
     * Counts the results per status.
     *
     * @return array<string, int>
     */
    public function summary(): array
    {
        $summary = array_fill_keys(['pass', 'warning', 'fail', 'error', 'skipped'], 0);
        foreach ($this->results as $result) {
            $summary[$result->status->value]++;
        }

        return $summary;
    }

    /**
     * Tells whether no warning, failure or error has one of the given severities.
     *
     * Only the listed severities count; higher ones are not included automatically.
     *
     * @param list<string> $failOn Severity names that fail the gate
     */
    public function gatePassed(array $failOn): bool
    {
        $thresholds = array_map(
            static fn (string $severity): int => self::severityRank(Severity::tryFrom($severity) ?? Severity::INFO),
            array_filter($failOn, 'is_string'),
        );
        foreach ($this->results as $result) {
            if (!in_array($result->status, [CheckStatus::WARN, CheckStatus::FAIL, CheckStatus::ERROR], true)) {
                continue;
            }
            if (in_array(self::severityRank($result->severity), $thresholds, true)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Maps a severity to a number so that severities can be compared.
     */
    private static function severityRank(Severity $severity): int
    {
        return match ($severity) {
            Severity::INFO => 0,
            Severity::WARNING => 1,
            Severity::ERROR => 2,
            Severity::HIGH => 3,
            Severity::CRITICAL => 4,
        };
    }
}
