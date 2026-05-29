<?php

/**
 * Error logging configuration.
 * Include this file early in any page that needs error logging.
 */

// Write errors to the project-root error.log
$errorLogFile = __DIR__ . '/../error.log';
ini_set('log_errors', '1');
ini_set('error_log', $errorLogFile);

// On production set this to '0' — errors logged, not displayed
ini_set('display_errors', '0');
error_reporting(E_ALL);

// Set your timezone
date_default_timezone_set('Asia/Kathmandu');

/**
 * Log a message to the central error log.
 *
 * @param string $message The message to log.
 * @param string $level   Severity level: 'ERROR', 'INFO', 'WARNING', 'DEBUG'
 */
function logMessage(string $message, string $level = 'ERROR'): void
{
    $formatted = sprintf(
        "[%s] [%s] %s%s",
        date('Y-m-d H:i:s'),
        strtoupper($level),
        $message,
        PHP_EOL
    );
    error_log($formatted);
}
