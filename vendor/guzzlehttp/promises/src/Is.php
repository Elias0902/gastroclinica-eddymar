<?php

declare(strict_types=1);

namespace GuzzleHttp\Promise;

<<<<<<< HEAD
=======
/**
 * @deprecated Is will be removed in guzzlehttp/promises:4.0. Use State instead.
 */
>>>>>>> c4f7e9abc5d4409420f6224d4c9dcbf9996b68f6
final class Is
{
    private function __construct()
    {
    }

    /**
     * Returns true if a promise is pending.
<<<<<<< HEAD
     */
    public static function pending(PromiseInterface $promise): bool
    {
        return $promise->getState() === PromiseInterface::PENDING;
=======
     *
     * @deprecated Is::pending() will be removed in guzzlehttp/promises:4.0. Use
     *             State::isPending() instead.
     */
    public static function pending(PromiseInterface $promise): bool
    {
        \trigger_deprecation(
            'guzzlehttp/promises',
            '3.1',
            '%s() is deprecated and will be removed in 4.0. Use %s::isPending() instead.',
            __METHOD__,
            State::class
        );

        return State::isPending($promise);
>>>>>>> c4f7e9abc5d4409420f6224d4c9dcbf9996b68f6
    }

    /**
     * Returns true if a promise is fulfilled or rejected.
<<<<<<< HEAD
     */
    public static function settled(PromiseInterface $promise): bool
    {
        return $promise->getState() !== PromiseInterface::PENDING;
=======
     *
     * @deprecated Is::settled() will be removed in guzzlehttp/promises:4.0. Use
     *             State::isSettled() instead.
     */
    public static function settled(PromiseInterface $promise): bool
    {
        \trigger_deprecation(
            'guzzlehttp/promises',
            '3.1',
            '%s() is deprecated and will be removed in 4.0. Use %s::isSettled() instead.',
            __METHOD__,
            State::class
        );

        return State::isSettled($promise);
>>>>>>> c4f7e9abc5d4409420f6224d4c9dcbf9996b68f6
    }

    /**
     * Returns true if a promise is fulfilled.
<<<<<<< HEAD
     */
    public static function fulfilled(PromiseInterface $promise): bool
    {
        return $promise->getState() === PromiseInterface::FULFILLED;
=======
     *
     * @deprecated Is::fulfilled() will be removed in guzzlehttp/promises:4.0.
     *             Use State::isFulfilled() instead.
     */
    public static function fulfilled(PromiseInterface $promise): bool
    {
        \trigger_deprecation(
            'guzzlehttp/promises',
            '3.1',
            '%s() is deprecated and will be removed in 4.0. Use %s::isFulfilled() instead.',
            __METHOD__,
            State::class
        );

        return State::isFulfilled($promise);
>>>>>>> c4f7e9abc5d4409420f6224d4c9dcbf9996b68f6
    }

    /**
     * Returns true if a promise is rejected.
<<<<<<< HEAD
     */
    public static function rejected(PromiseInterface $promise): bool
    {
        return $promise->getState() === PromiseInterface::REJECTED;
=======
     *
     * @deprecated Is::rejected() will be removed in guzzlehttp/promises:4.0.
     *             Use State::isRejected() instead.
     */
    public static function rejected(PromiseInterface $promise): bool
    {
        \trigger_deprecation(
            'guzzlehttp/promises',
            '3.1',
            '%s() is deprecated and will be removed in 4.0. Use %s::isRejected() instead.',
            __METHOD__,
            State::class
        );

        return State::isRejected($promise);
>>>>>>> c4f7e9abc5d4409420f6224d4c9dcbf9996b68f6
    }
}
