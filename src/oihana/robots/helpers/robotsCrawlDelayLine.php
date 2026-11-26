<?php

namespace oihana\robots\helpers ;

use InvalidArgumentException ;

use function preg_match ;
use function sprintf ;
use function trim ;

/**
 * Writes the `Crawl-delay` line of a `robots.txt` group.
 *
 * The delay is a number of seconds, whole or with a decimal point (`10`, `0.5`), as the robots
 * that read this field expect it. Anything else is refused rather than written: a robot that
 * cannot read the value ignores the line.
 *
 * @param int|float|string $delay The delay, in seconds.
 *
 * @return string The line, without its line ending: `Crawl-delay: 10`.
 *
 * @throws InvalidArgumentException When the delay is not a number of seconds.
 *
 * @example
 * ```php
 * use function oihana\robots\helpers\robotsCrawlDelayLine;
 *
 * robotsCrawlDelayLine( 10 ) ;    // 'Crawl-delay: 10'
 * robotsCrawlDelayLine( '0.5' ) ; // 'Crawl-delay: 0.5'
 * ```
 *
 * @package oihana\robots\helpers
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.1.0
 */
function robotsCrawlDelayLine( int|float|string $delay ) :string
{
    $value = trim( (string) $delay ) ;

    if ( !preg_match( '/^\d+(\.\d+)?$/' , $value ) )
    {
        throw new InvalidArgumentException( sprintf( 'A robots.txt Crawl-delay is a number of seconds, not "%s".' , $value ) ) ;
    }

    return 'Crawl-delay: ' . $value ;
}
