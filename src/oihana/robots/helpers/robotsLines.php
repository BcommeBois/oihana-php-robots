<?php

namespace oihana\robots\helpers ;

use function count ;
use function preg_split ;

/**
 * Splits a `robots.txt` text into its lines, each one with the line ending that closes it.
 *
 * Joining the contents and the endings again gives the text back, byte for byte: a file in
 * `\r\n`, one in `\n`, one that mixes them, one without a line ending at its end. This is what
 * lets the other helpers of this namespace change a few lines of a file and leave every other
 * byte as it was.
 *
 * The last line has an empty ending when the text does not end with one. An empty text has no
 * line, and a text that ends with a line ending has no empty line after it.
 *
 * @param string $text The contents of a `robots.txt` file.
 *
 * @return list<array{0: string, 1: string}> Each line: its contents, then its ending (`"\n"`,
 *                                           `"\r\n"`, `"\r"` or `''`).
 *
 * @example
 * ```php
 * use function oihana\robots\helpers\robotsLines;
 *
 * robotsLines( "User-agent: *\r\nDisallow: /tmp/" ) ;
 * // [ [ 'User-agent: *' , "\r\n" ] , [ 'Disallow: /tmp/' , '' ] ]
 * ```
 *
 * @package oihana\robots\helpers
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.1.0
 */
function robotsLines( string $text ) :array
{
    if ( $text === '' )
    {
        return [] ;
    }

    $pieces = preg_split( '/(\r\n|\n|\r)/' , $text , -1 , PREG_SPLIT_DELIM_CAPTURE ) ?: [ $text ] ;
    $lines  = [] ;
    $count  = count( $pieces ) ;

    for ( $index = 0 ; $index < $count ; $index += 2 )
    {
        $contents = $pieces[ $index ] ;
        $ending   = $pieces[ $index + 1 ] ?? '' ;

        // The piece after the last ending is empty when the text ends with one: not a line.

        if ( $contents === '' && $ending === '' )
        {
            continue ;
        }

        $lines[] = [ $contents , $ending ] ;
    }

    return $lines ;
}
