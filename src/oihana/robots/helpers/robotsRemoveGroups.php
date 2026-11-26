<?php

namespace oihana\robots\helpers ;

use InvalidArgumentException ;

use function array_count_values ;
use function count ;
use function sprintf ;

/**
 * Removes one or several groups from a `robots.txt` text, in one call: their own lines, and
 * nothing else.
 *
 * A group's own lines are its `User-agent` lines, its rules and its `Crawl-delay` (see
 * {@see robotsGroups()}). A comment right above it, a blank line, a `Sitemap` stay: nothing says
 * for sure that they belong to that group.
 *
 * The places all come from one reading of the text, and the groups go in one pass. That is why
 * this takes a list rather than one group: removing group 2 brings the next ones up, the former
 * group 4 becoming the third, and a caller who removed them one by one with the places read at
 * the start would reach the wrong group from the second call on. To remove every group of a
 * robot, give this the places {@see robotsGroupsFor()} finds.
 *
 * @param string    $text   The contents of a `robots.txt` file.
 * @param list<int> $groups The places of the groups in the list of {@see robotsGroups()}, from 0,
 *                          in any order.
 *
 * @return string The text without those groups; the text itself when the list is empty.
 *
 * @throws InvalidArgumentException When a place is not one of a group, or is given twice.
 *                                  Nothing is removed then.
 *
 * @example
 * ```php
 * use function oihana\robots\helpers\robotsRemoveGroups;
 *
 * $text = "User-agent: *\nDisallow: /tmp/\n\nUser-agent: ABot\nDisallow: /\n\nUser-agent: BBot\nDisallow: /\n" ;
 *
 * robotsRemoveGroups( $text , [ 1 , 2 ] ) ;
 * // "User-agent: *\nDisallow: /tmp/\n\n\n"
 * ```
 *
 * @package oihana\robots\helpers
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.1.0
 */
function robotsRemoveGroups( string $text , array $groups ) :string
{
    $read  = robotsGroups( $text ) ;
    $count = count( $read ) ;

    foreach ( array_count_values( $groups ) as $place => $times )
    {
        if ( !isset( $read[ $place ] ) )
        {
            throw new InvalidArgumentException( sprintf( 'No group %d in this robots.txt: it has %d.' , $place , $count ) ) ;
        }

        if ( $times > 1 )
        {
            throw new InvalidArgumentException( sprintf( 'Group %d is given %d times to remove.' , $place , $times ) ) ;
        }
    }

    $numbers = [] ;

    foreach ( $groups as $place )
    {
        foreach ( $read[ $place ][ 'lines' ] as $number )
        {
            $numbers[] = $number ;
        }
    }

    return robotsRemoveLines( $text , $numbers ) ;
}
