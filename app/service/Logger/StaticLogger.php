<?php

namespace app\service\Logger;

use Monolog\Formatter\LineFormatter;
use Monolog\Handler\RotatingFileHandler;
use Monolog\Logger;

class StaticLogger
{
    private static array $instances = [];

    private static function getInstance(string $channel = 'app', string $path = 'storage/logs'): Logger
    {
        // Уникальный ключ для кэширования: путь + имя канала
        $key = $path . '::' . $channel;

        if (!isset(self::$instances[$key])) {
            if (!is_dir($path)) {
                mkdir($path, 0755, true);
            }

            $logger = new Logger($channel);

            // RotatingFileHandler создает файлы вида app-2026-12-12.log
            $handler = new RotatingFileHandler(
                filename: "$path/$channel.log",
                maxFiles: 7, // Хранить логи за 2 недели
                level: Logger::DEBUG
            );

            $formatter = new LineFormatter(
                format: "[%datetime%] %channel%.%level_name%: %message% %context% %extra%\n",
                dateFormat: "Y-m-d H:i:s"
            );

            $handler->setFormatter($formatter);
            $logger->pushHandler($handler);

            self::$instances[$key] = $logger;
        }

        return self::$instances[$key];
    }

    public static function channel(string $name, string $path = 'storage/logs'): Logger
    {
        return self::getInstance($name, $path);
    }

    public static function info(string $message, array $context = [], string $channel = 'app', string $path = 'storage/logs'): void
    {
        self::getInstance($channel, $path)->info($message, $context);
    }

    public static function error(string $message, array $context = [], string $channel = 'app', string $path = 'storage/logs'): void
    {
        self::getInstance($channel, $path)->error($message, $context);
    }

    public static function debug(string $message, array $context = [], string $channel = 'app', string $path = 'storage/logs'): void
    {
        self::getInstance($channel, $path)->debug($message, $context);
    }

    public static function warning(string $message, array $context = [], string $channel = 'app', string $path = 'storage/logs'): void
    {
        self::getInstance($channel, $path)->warning($message, $context);
    }

    public function emergency(string $message, array $context = [], string $channel = 'app', string $path = 'storage/logs'): void
    {
        self::getInstance($channel, $path)->emergency($message, $context);
    }

    public function critical(string $message, array $context = [], string $channel = 'app', string $path = 'storage/logs'): void
    {
        self::getInstance($channel, $path)->critical($message, $context);
    }

    public function alert(string $message, array $context = [], string $channel = 'app', string $path = 'storage/logs'): void
    {
        self::getInstance($channel, $path)->alert($message, $context);
    }
}