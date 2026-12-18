<?php

declare(strict_types=1);

namespace Clesson\SilverStripeCodeGuard\Check;

use Clesson\SilverStripeCodeGuard\Support\ExecutableLocator;
use Symfony\Component\Process\Process;

/**
 * Runs an external code quality tool such as PHPStan, PHPCS or PHPUnit when the project enables it.
 *
 * @package Clesson\SilverStripeCodeGuard
 * @subpackage Check
 */
final class CodeQualityToolCheck implements QualityCheckInterface
{
    /**
     * @param string $tool Key of the tool below checks.code_quality
     * @param string $executableName Name of the binary
     * @param ExecutableLocator $executables Finds the project-local or global tool binary
     */
    public function __construct(
        private readonly string $tool,
        private readonly string $executableName,
        private readonly ExecutableLocator $executables,
    ) {
    }

    /**
     * Returns the check name that appears in every result of this check.
     */
    public function getName(): string
    {
        return strtoupper($this->tool) . ' analysis';
    }

    /**
     * Returns the group that selects this check with the --group option.
     */
    public function getGroup(): CheckGroup
    {
        return CheckGroup::CODE_QUALITY;
    }

    /**
     * Runs the tool with the configured arguments and reports a non-zero exit code as a failure.
     *
     * @return list<CheckResult>
     */
    public function run(CheckContext $context): array
    {
        $configuration = $context->checkConfiguration('code_quality')[$this->tool] ?? [];
        if (!is_array($configuration) || ($configuration['enabled'] ?? false) !== true) {
            return [CheckResult::issue(
                $this->getName(),
                $this->getGroup(),
                CheckStatus::SKIP,
                Severity::INFO,
                strtoupper($this->tool) . ' execution is disabled; enable it explicitly in .codeguard.yml.',
            )];
        }

        $executable = $this->executables->find($this->executableName, $context->projectPath);
        if ($executable === null) {
            $missingIsError = ($configuration['missing'] ?? 'warning') === 'error';

            return [CheckResult::issue(
                $this->getName(),
                $this->getGroup(),
                $missingIsError ? CheckStatus::ERROR : CheckStatus::WARN,
                $missingIsError ? Severity::ERROR : Severity::WARNING,
                strtoupper($this->tool) . ' is not installed; the configured analysis was not performed.',
                suggestion: 'Install the tool as a project development dependency and rerun CodeGuard.',
            )];
        }

        $arguments = $configuration['command'] ?? [];
        if (!is_array($arguments) || array_filter($arguments, static fn ($value): bool => !is_string($value)) !== []) {
            return [CheckResult::issue(
                $this->getName(),
                $this->getGroup(),
                CheckStatus::ERROR,
                Severity::ERROR,
                "The checks.code_quality.{$this->tool}.command setting must be a list of strings.",
                '.codeguard.yml',
            )];
        }

        $process = new Process([$executable, ...$arguments], $context->projectPath, timeout: 300);
        $process->run();
        if (!$process->isSuccessful()) {
            $output = trim($process->getErrorOutput() ?: $process->getOutput());

            return [CheckResult::issue(
                $this->getName(),
                $this->getGroup(),
                CheckStatus::FAIL,
                Severity::ERROR,
                strtoupper($this->tool) . ' reported a problem (exit ' . $process->getExitCode() . '): ' . substr($output, 0, 2000),
                suggestion: 'Review the tool output and resolve findings using the project’s existing configuration.',
            )];
        }

        return [CheckResult::pass($this->getName(), $this->getGroup(), strtoupper($this->tool) . ' completed successfully.')];
    }
}
