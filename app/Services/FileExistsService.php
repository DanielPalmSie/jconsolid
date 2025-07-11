<?php

namespace App\Services;


use Symfony\Component\HttpFoundation\Response;

/**
 * Class FileExistsService
 * @package App\Services
 *
 * Provides helper functions to check if files exists
 * in different locations
 */
class FileExistsService {

    /**
     * Checks if the file exists on the local file system
     *
     * @param string $path
     * @return bool
     */
    public static function existsLocally(string $path): bool {
        return !empty($path) && file_exists($path);
    }

    /**
     * Checks if a file exists in the storage directory
     *
     * @param string $path
     * @return bool
     */
    public static function isInStorage(string $path): bool {
        return self::existsLocally(storage_path($path));
    }

    /**
     * Checks if a file exists in resources directory
     *
     * @param string $path
     * @return bool
     */
    public static function isInResources(string $path): bool {
        return self::existsLocally(resource_path($path));
    }

    /**
     * Get the file response code for the headers
     *
     * @param string $path
     * @return int
     */
    public static function getFileResponseCode(string $url): int
    {
        if (empty($url)) return Response::HTTP_NOT_FOUND;

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_NOBODY, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return $code;
    }

    /**
     * Checks if a file exists on a remote url
     *
     * @param string $url
     * @param bool $softCheck - If enabled, any non 404 response is accepted, else it has to be 2XX
     * @return bool
     */
    public static function existsRemotely(string $url, bool $softCheck = false): bool
    {
        $code = self::getFileResponseCode($url);

        return ($softCheck)
            ? ($code != Response::HTTP_NOT_FOUND)
            : ($code > 199 & $code < 300);
    }
}
