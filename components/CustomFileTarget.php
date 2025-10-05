<?php

namespace app\components;

use Yii;
use yii\log\FileTarget;
use yii\log\Logger;

class CustomFileTarget extends FileTarget
{
    /**
     * Formats a log message for display as a string.
     * @param array $message the log message to be formatted.
     * The message structure follows that in [[\yii\log\Logger::messages]].
     * @return string the formatted message
     */
    public function formatMessage($message)
    {
        
        list($text, $level, $category, $timestamp) = $message;
        $level = Logger::getLevelName($level);
       
        $time = date('Y-m-d H:i:s', $timestamp);
        return "[$time] [$level] [$category] $text\n";
    }
}
