<?php

namespace oihana\robots\helpers ;

use function explode ;
use function str_contains ;
use function str_starts_with ;
use function strtolower ;
use function substr ;
use function trim ;

/**
 * Reads the field of one line of a `robots.txt` text: its name and its value.
 *
 * A comment runs from `#` to the end of the line and is left out. The name is given in lower
 * case, since robots read it without regard to case (`User-Agent`, `user-agent`), and the value
 * without the blanks around it. A UTF-8 byte order mark at the start of the line, which an
 * editor may leave at the start of a file, is not part of the name.
 *
 * @param string $line One line, without its line ending.
 *
 * @return null|array{0: string, 1: string} The name and the value, or null for a line with no
 *                                          field: a blank line, a comment, a line with no `:`.
 *
 * @example
 * ```php
 * use function oihana\robots\helpers\robotsField;
 *
 * robotsField( 'Disallow: /tmp/ # private' ) ; // [ 'disallow' , '/tmp/' ]
 * robotsField( '# a comment' ) ;               // null
 * ```
 *
 * @package oihana\robots\helpers
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.1.0
 */
function robotsField( string $line ) :?array
{
    if ( str_starts_with( $line , "\xEF\xBB\xBF" ) )
    {
        $line = substr( $line , 3 ) ;
    }

    $line = explode( '#' , $line , 2 )[ 0 ] ;

    if ( !str_contains( $line , ':' ) )
    {
        return null ;
    }

    [ $name , $value ] = explode( ':' , $line , 2 ) ;

    $name = strtolower( trim( $name ) ) ;

    return $name === '' ? null : [ $name , trim( $value ) ] ;
}
