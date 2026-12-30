<?php
/**
 * Adyen API Library for PHP
 *
 * Copyright (c) 2020 Adyen B.V.
 * This file is open source and available under the MIT license.
 * See the LICENSE file for more info.
 *
 */

namespace Adyen\Tests\Support;

trait CapturesErrorLogTrait
{
    /**
     * Redirect PHP error_log output to a temporary file for the duration of an operation.
     */
    protected function captureErrorLog(callable $operation): string
    {
        $originalErrorLog = (string) ini_get('error_log');
        $log = tempnam(sys_get_temp_dir(), 'adyen-log-');
        self::assertIsString($log);

        try {
            ini_set('error_log', $log);
            $operation();

            return (string) file_get_contents($log);
        } finally {
            ini_set('error_log', $originalErrorLog);
            unlink($log);
        }
    }
}
