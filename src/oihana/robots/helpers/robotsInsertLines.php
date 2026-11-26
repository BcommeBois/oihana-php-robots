<?php

namespace oihana\robots\helpers ;

use InvalidArgumentException ;

use function array_splice ;
use function count ;
use function implode ;
use function sprintf ;

/**
 * Inserts lines into a `robots.txt` text, after a given line, and leaves every other byte as it
 * was.
 *
 * The new lines end with the line ending the text already uses — the first one it holds — or
 * `\n` when it holds none. When they go after a last line that has no line ending, that line gets
 * one: it is the only byte the insertion adds outside the new lines.
 *
 * @param string       $text  The contents of a `robots.txt` file.
 * @param int          $after The number of the line to insert after, from 1, as
 *                            {@see robotsLines()} counts them; 0 inserts at the top.
 * @param list<string> $lines The lines to insert, without their line endings.
 *
 * @return string The text with the lines inserted; the text itself when there is none to insert.
 *
 * @throws InvalidArgumentException When the line to insert after is not in the text.
 *
 * @example
 * ```php
 * use function oihana\robots\helpers\robotsInsertLines;
 *
 * robotsInsertLines( "User-agent: *\r\nDisallow: /tmp/" , 1 , [ 'Disallow: /private/' ] ) ;
 * // "User-agent: *\r\nDisallow: /private/\r\nDisallow: /tmp/"
 * ```
 *
 * @package oihana\robots\helpers
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.1.0
 */
function robotsInsertLines( string $text , int $after , array $lines ) :string
{
    $read  = robotsLines( $text ) ;
    $count = count( $read ) ;

    if ( $after < 0 || $after > $count )
    {
        throw new InvalidArgumentException( sprintf( 'No line %d to insert after: the text has %d line(s).' , $after , $count ) ) ;
    }

    if ( $lines === [] )
    {
        return $text ;
    }

    $ending = "\n" ;

    foreach ( $read as [ , $end ] )
    {
        if ( $end !== '' )
        {
            $ending = $end ;
            break ;
        }
    }

    if ( $after === $count && $count > 0 && $read[ $count - 1 ][ 1 ] === '' )
    {
        $read[ $count - 1 ][ 1 ] = $ending ;
    }

    $new = [] ;

    foreach ( $lines as $line )
    {
        $new[] = [ $line , $ending ] ;
    }

    array_splice( $read , $after , 0 , $new ) ;

    $out = [] ;

    foreach ( $read as [ $contents , $end ] )
    {
        $out[] = $contents . $end ;
    }

    return implode( '' , $out ) ;
}
