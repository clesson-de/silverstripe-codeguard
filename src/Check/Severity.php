<?php

declare(strict_types=1);

namespace Clesson\SilverStripeCodeGuard\Check;

/**
 * Severity levels of a result, from lowest to highest; gate.fail_on refers to their values.
 *
 * @package Clesson\SilverStripeCodeGuard
 * @subpackage Check
 */
enum Severity: string
{
    case INFO = 'info';
    case WARNING = 'warning';
    case ERROR = 'error';
    case HIGH = 'high';
    case CRITICAL = 'critical';
}
