<?php

namespace oihana\robots\helpers ;

use InvalidArgumentException ;

use function count ;
use function sprintf ;

/**
 * Removes the `Crawl-delay` of a group of a `robots.txt` text: its line, and nothing else.
 *
 * A group with several loses them all (see {@see robotsCrawlDelayLines()}). The other groups keep
 * theirs.
 *
 * @param string $text  The contents of a `robots.txt` file.
 * @param int    $group The group's place in the list of {@see robotsGroups()}, from 0.
 *
 * @return string The text without the group's delay.
 *
 * @throws InvalidArgumentException When there is no such group, or the group has no `Crawl-delay`.
 *
 * @example
 * ```php
 * use function oihana\robots\helpers\robotsRemoveCrawlDelay;
 *
 * robotsRemoveCrawlDelay( "User-agent: ExampleBot\nCrawl-delay: 10\nDisallow: /tmp/\n" , 0 ) ;
 * // "User-agent: ExampleBot\nDisallow: /tmp/\n"
 * ```
 *
 * @package oihana\robots\helpers
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.1.0
 */
function robotsRemoveCrawlDelay( string $text , int $group ) :string
{
    $groups = robotsGroups( $text ) ;

    if ( !isset( $groups[ $group ] ) )
    {
        throw new InvalidArgumentException( sprintf( 'No group %d in this robots.txt: it has %d.' , $group , count( $groups ) ) ) ;
    }

    $numbers = robotsCrawlDelayLines( $text , $groups[ $group ] ) ;

    if ( $numbers === [] )
    {
        throw new InvalidArgumentException( sprintf( 'Group %d of this robots.txt has no Crawl-delay.' , $group ) ) ;
    }

    return robotsRemoveLines( $text , $numbers ) ;
}
