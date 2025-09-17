<?php

namespace App\Logging;

use DateTime;
use DateTimeZone;
use Monolog\Formatter\JsonFormatter;
use Monolog\LogRecord;

// digunakan untuk memformat keluaran dari log
class JsonFormatterCustom extends JsonFormatter
{

    public function format(LogRecord $record): string
    {
        $date = new DateTime('now', new DateTimeZone('Asia/Jakarta'));

        $customRecord = [
            'timestamp' => $date->format('Y-m-d H:i'),
            'log_level' => $record['level_name'],
            'channel' => $record['channel'],
            'message' => $record['message'],
            'context' => $record['context'],
            'extra' => $record['extra'],
        ];

        return json_encode($customRecord, JSON_PRETTY_PRINT) . "\n";
    }
}
