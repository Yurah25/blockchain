<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Debug\ExceptionHandler;
use CodeIgniter\Debug\ExceptionHandlerInterface;
use Psr\Log\LogLevel;
use Throwable;

/**
 * CertiChain Exception Configuration
 *
 * Configuration for application error handling.
 */
class Exceptions extends BaseConfig
{
    /**
     * Enable exception logging.
     */
    public bool $log = true;

    /**
     * HTTP status codes excluded from logging.
     */
    public array $ignoreCodes = [404];

    /**
     * Error views directory.
     */
    public string $errorViewPath = APPPATH . 'Views/errors';

    /**
     * Sensitive information hidden from error traces.
     */
    public array $sensitiveDataInTrace = [];

    /**
     * Log deprecated errors instead of throwing them.
     */
    public bool $logDeprecations = true;

    /**
     * Deprecation logging level.
     */
    public string $deprecationLogLevel = LogLevel::WARNING;

    /**
     * Default CodeIgniter exception handler.
     */
    public function handler(
        int $statusCode,
        Throwable $exception
    ): ExceptionHandlerInterface {
        return new ExceptionHandler($this);
    }
}
