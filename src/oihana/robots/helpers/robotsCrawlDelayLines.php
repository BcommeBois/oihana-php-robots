<?php

namespace oihana\robots\helpers ;

/**
 * Finds every `Crawl-delay` line of a group of a `robots.txt` text.
 *
 * {@see robotsGroups()} gives a group's first `Crawl-delay` only, the one robots read. A file can
 * hold more than one in a group, written by hand or by two tools: changing or removing the delay
 * has to reach them all, or the group still says two things.
 *
 * @param string                    $text  The contents of a `robots.txt` file.
 * @param array{lines: list<int>}   $group A group of that text, from {@see robotsGroups()}.
 *
 * @return list<int> The numbers of those lines, from 1, ascending. Empty when the group has none.
 *
 * @example
 * ```php
 * use function oihana\robots\helpers\robotsCrawlDelayLines;
 * use function oihana\robots\helpers\robotsGroups;
 *
 * $text = "User-agent: ExampleBot\nCrawl-delay: 10\nDisallow: /tmp/\nCrawl-delay: 5\n" ;
 *
 * robotsCrawlDelayLines( $text , robotsGroups( $text )[ 0 ] ) ; // [ 2 , 4 ]
 * ```
 *
 * @package oihana\robots\helpers
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.1.0
 */
function robotsCrawlDelayLines( string $text , array $group ) :array
{
    $lines   = robotsLines( $text ) ;
    $numbers = [] ;

    foreach ( $group[ 'lines' ] as $number )
    {
        $read = robotsField( $lines[ $number - 1 ][ 0 ] ?? '' ) ;

        if ( $read !== null && $read[ 0 ] === 'crawl-delay' )
        {
            $numbers[] = $number ;
        }
    }

    return $numbers ;
}
