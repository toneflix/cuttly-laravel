<?php

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "uses()" function to bind a different classes or traits.
|
*/

use Dotenv\Dotenv;
use Toneflix\Cuttly\Tests\TestCase;
use ToneflixCode\CuttlyPhp\Exceptions\FailedRequestException;

uses(TestCase::class)->in(__DIR__);

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

function loadEnv()
{
    // Load the .env file
    $dotenv = Dotenv::createImmutable(__DIR__.'/..');

    $dotenv->safeLoad();
}

/**
 * Pause before a live Cutt.ly test so its calls stay within the API's per-minute limit.
 */
function throttleLiveApi(): void
{
    $seconds = (int) getenv('CUTTLY_THROTTLE_SECONDS');

    if ($seconds > 0) {
        sleep($seconds);
    }
}

/**
 * Run a live Cutt.ly test, waiting out the rate limit and trying once more if Cutt.ly refuses it.
 */
function retryWhenThrottled(Closure $test): mixed
{
    try {
        return $test();
    } catch (FailedRequestException $exception) {
        $seconds = (int) getenv('CUTTLY_THROTTLE_SECONDS');

        if ($seconds <= 0 || ! str_contains($exception->getMessage(), 'Too many requests')) {
            throw $exception;
        }

        sleep($seconds);

        return $test();
    }
}
