<?php

namespace App\Contracts;

/**
 * A helper class to identify global constants
 */
final class Constants {

    public final const DB_DATE_FORMAT = 'Y-m-d H:i:s';

    /**
     * @param $timeStamp
     * @return string
     */
    public static function formatTimestamp($timeStamp): string
    {
        return date(self::DB_DATE_FORMAT, $timeStamp);
    }
}
