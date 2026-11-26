<?php

namespace oihana\robots\helpers ;

use InvalidArgumentException ;

use function count ;
use function end ;
use function implode ;
use function preg_replace ;
use function sprintf ;
use function trim ;

/**
 * Sets the `Crawl-delay` of a group of a `robots.txt` text, and leaves every other byte as it was.
 *
 * When the group has one, its value is replaced, and only its value: the field as written and a
 * comment at the end of the line stay. A group with several gets the value on each of them (see
 * {@see robotsCrawlDelayLines()}). When it has none, a line is added right after its `User-agent`
 * lines.
 *
 * @param string           $text  The contents of a `robots.txt` file.
 * @param int              $group The group's place in the list of {@see robotsGroups()}, from 0.
 * @param int|float|string $delay The delay, in seconds (see {@see robotsCrawlDelayLine()}).
 *
 * @return string The text with the delay set; the text itself when the group already has it.
 *
 * @throws InvalidArgumentException When there is no such group, or the delay is not a number of
 *                                  seconds.
 *
 * @example
 * ```php
 * use function oihana\robots\helpers\robotsSetCrawlDelay;
 *
 * robotsSetCrawlDelay( "User-agent: ExampleBot\nCrawl-delay: 10 # slow down\n" , 0 , 30 ) ;
 * // "User-agent: ExampleBot\nCrawl-delay: 30 # slow down\n"
 *
 * robotsSetCrawlDelay( "User-agent: ExampleBot\nDisallow: /tmp/\n" , 0 , 30 ) ;
 * // "User-agent: ExampleBot\nCrawl-delay: 30\nDisallow: /tmp/\n"
 * ```
 *
 * @package oihana\robots\helpers
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.1.0
 */
function robotsSetCrawlDelay( string $text , int $group , int|float|string $delay ) :string
{
    $groups = robotsGroups( $text ) ;

    if ( !isset( $groups[ $group ] ) )
    {
        throw new InvalidArgumentException( sprintf( 'No group %d in this robots.txt: it has %d.' , $group , count( $groups ) ) ) ;
    }

    $line    = robotsCrawlDelayLine( $delay ) ;
    $value   = trim( (string) $delay ) ;
    $numbers = robotsCrawlDelayLines( $text , $groups[ $group ] ) ;

    if ( $numbers === [] )
    {
        $agentLines = $groups[ $group ][ 'agentLines' ] ;

        return robotsInsertLines( $text , (int) end( $agentLines ) , [ $line ] ) ;
    }

    $lines = robotsLines( $text ) ;

    foreach ( $numbers as $number )
    {
        $lines[ $number - 1 ][ 0 ] = (string) preg_replace
        (
            '/^(\s*(?:\xEF\xBB\xBF)?\s*[^:#]*:\s*)([^#]*?)(\s*(?:#.*)?)$/' ,
            '${1}' . $value . '${3}' ,
            $lines[ $number - 1 ][ 0 ]
        ) ;
    }

    $out = [] ;

    foreach ( $lines as [ $contents , $end ] )
    {
        $out[] = $contents . $end ;
    }

    return implode( '' , $out ) ;
}
