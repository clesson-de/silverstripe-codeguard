<?php

declare(strict_types=1);

namespace Clesson\SilverStripeCodeGuard\Check;

/**
 * Describes one outcome of a check, with the affected file and a suggestion where available.
 *
 * @package Clesson\SilverStripeCodeGuard
 * @subpackage Check
 */
final readonly class CheckResult
{
    /**
     * @param string $check Name of the check that produced the result
     * @param CheckGroup $group Group of that check
     * @param CheckStatus $status Outcome of the check
     * @param Severity $severity Severity evaluated by the quality gate
     * @param string $description Explanation shown to the user
     * @param string|null $file Affected file, relative to the project root
     * @param int|null $line Affected line, starting at 1
     * @param string|null $suggestion Advice on how to resolve the finding
     */
    public function __construct(
        public string $check,
        public CheckGroup $group,
        public CheckStatus $status,
        public Severity $severity,
        public string $description,
        public ?string $file = null,
        public ?int $line = null,
        public ?string $suggestion = null,
    ) {
    }

    /**
     * Creates the result of a check that found no problems.
     */
    public static function pass(string $check, CheckGroup $group, string $description): self
    {
        return new self($check, $group, CheckStatus::PASS, Severity::INFO, $description);
    }

    /**
     * Creates a result for anything other than a pass: a finding, a failed run or a skipped check.
     */
    public static function issue(
        string $check,
        CheckGroup $group,
        CheckStatus $status,
        Severity $severity,
        string $description,
        ?string $file = null,
        ?int $line = null,
        ?string $suggestion = null,
    ): self {
        return new self($check, $group, $status, $severity, $description, $file, $line, $suggestion);
    }
}
