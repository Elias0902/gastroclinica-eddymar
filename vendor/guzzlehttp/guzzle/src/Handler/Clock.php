<?php

declare(strict_types=1);

namespace GuzzleHttp\Handler;

/**
 * @internal
 */
final class Clock
{
    private function __construct()
    {
    }

    /**
     * Returns the current monotonic clock reading in seconds.
     */
    public static function now(): float
    {
        return \hrtime(true) / 1e9;
    }
<<<<<<< HEAD
=======

    public static function sleep(int $microseconds): void
    {
        while ($microseconds > 0) {
            $slice = \min($microseconds, 0xFFFFFFFF);
            \usleep($slice);
            $microseconds -= $slice;
        }
    }
>>>>>>> c4f7e9abc5d4409420f6224d4c9dcbf9996b68f6
}
