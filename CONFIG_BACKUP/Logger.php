<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Log\Handlers\FileHandler;
use CodeIgniter\Log\Handlers\HandlerInterface;

/**
 * CertiChain Logger Configuration
 *
 * CodeIgniter 4.7.6
 */
class Logger extends BaseConfig
{
    /**
     * Error logging threshold.
     *
     * 0 = Disabled
     * 1 = Emergency
     * 2 = Alert
     * 3 = Critical
     * 4 = Error
     * 5 = Warning
     * 6 = Notice
     * 7 = Info
     * 8 = Debug
     * 9 = All messages
     */
    public $threshold = (ENVIRONMENT === 'production') ? 4 : 9;

    /**
     * Log date format.
     */
    public string $dateFormat = 'Y-m-d H:i:s';

    /**
     * Log handlers.
     *
     * @var array<class-string<HandlerInterface>, array>
     */
    public array $handlers = [
        FileHandler::class => [
            'handles' => [
                'critical',
                'alert',
                'emergency',
                'debug',
                'error',
                'info',
                'notice',
                'warning',
            ],

            'fileExtension' => '',
            'filePermissions' => 0644,
            'path' => '',
        ],
    ];
}
