<?php

namespace oihana\robots\helpers ;

use InvalidArgumentException ;

use function array_count_values ;
use function array_flip ;
use function count ;
use function implode ;
use function sprintf ;

/**
 * Removes lines from a `robots.txt` text, each with its line ending, and leaves every other byte
 * as it was.
 *
 * All the numbers come from one reading of the text, and the lines go in one pass: removing
 * line 2 does not make line 4 the third one before line 4 is removed.
 *
 * @param string    $text    The contents of a `robots.txt` file.
 * @param list<int> $numbers The numbers of the lines to remove, from 1, as {@see robotsLines()}
 *                           counts them, in any order.
 *
 * @return string The text without those lines; the text itself when there is none to remove.
 *
 * @throws InvalidArgumentException When a number is not a line of the text, or is given twice.
 *                                  Nothing is removed then.
 *
 * @example
 * ```php
 * use function oihana\robots\helpers\robotsRemoveLines;
 *
 * robotsRemoveLines( "User-agent: *\nDisallow: /tmp/\nDisallow: /private/\n" , [ 2 ] ) ;
 * // "User-agent: *\nDisallow: /private/\n"
 * ```
 *
 * @package oihana\robots\helpers
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.1.0
 */
function robotsRemoveLines( string $text , array $numbers ) :string
{
    $read  = robotsLines( $text ) ;
    $count = count( $read ) ;

    foreach ( array_count_values( $numbers ) as $number => $times )
    {
        if ( $number < 1 || $number > $count )
        {
            throw new InvalidArgumentException( sprintf( 'No line %d to remove: the text has %d line(s).' , $number , $count ) ) ;
        }

        if ( $times > 1 )
        {
            throw new InvalidArgumentException( sprintf( 'Line %d is given %d times to remove.' , $number , $times ) ) ;
        }
    }

    if ( $numbers === [] )
    {
        return $text ;
    }

    $gone = array_flip( $numbers ) ;
    $out  = [] ;

    foreach ( $read as $index => [ $contents , $end ] )
    {
        if ( !isset( $gone[ $index + 1 ] ) )
        {
            $out[] = $contents . $end ;
        }
    }

    return implode( '' , $out ) ;
}
