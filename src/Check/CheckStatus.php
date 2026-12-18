<?php

declare(strict_types=1);

namespace Clesson\SilverStripeCodeGuard\Check;

/**
 * Outcome of a check: FAIL is a finding, ERROR means that the check could not be completed.
 *
 * @package Clesson\SilverStripeCodeGuard
 * @subpackage Check
 */
enum CheckStatus: string
{
    case PASS = 'pass';
    case WARN = 'warning';
    case FAIL = 'fail';
    case ERROR = 'error';
    case SKIP = 'skipped';
}
