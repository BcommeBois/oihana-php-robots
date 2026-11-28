<?php

namespace oihana\robots\helpers ;

use function preg_match ;
use function preg_quote ;
use function str_ends_with ;
use function str_replace ;
use function substr ;

/**
 * Tells whether the value of a rule reaches an address, as RFC 9309 compares them.
 *
 * The value is the start of the address, path and query together: `/private/` reaches
 * `/private/a/b`. A `*` stands for any run of characters, so `/*?session=` reaches
 * `/shop/a?session=3`; a `$` at the end anchors the end of the address. Every other character is
 * itself, `?` and `.` included. An empty value reaches nothing: `Disallow:` alone closes nothing.
 *
 * The address is compared as given: its `%` are not decoded.
 *
 * @param string $value  The value of the rule: `/private/`, `/*?session=`, `/*.pdf$`.
 * @param string $target The address, path and query: `/shop/a?session=3`.
 *
 * @return bool True when the rule reaches the address.
 *
 * @example
 * ```php
 * use function oihana\robots\helpers\robotsRuleMatches;
 *
 * robotsRuleMatches( '/*?session=' , '/shop/a?session=3' ) ;       // true
 * robotsRuleMatches( '/*?session=' , '/shop/a?page=2&session=3' ) ; // false: not right after the ?
 * robotsRuleMatches( '/*.pdf$'     , '/a/b.pdf?x=1' ) ;            // false: $ anchors the end
 * ```
 *
 * @package oihana\robots\helpers
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.1.0
 */
function robotsRuleMatches( string $value , string $target ) :bool
{
    if( $value === '' )
    {
        return false ;
    }

    $anchored = str_ends_with( $value , '$' ) ;
    $pattern  = str_replace( '\*' , '.*' , preg_quote( $anchored ? substr( $value , 0 , -1 ) : $value , '#' ) ) ;

    return preg_match( '#^' . $pattern . ( $anchored ? '$' : '' ) . '#s' , $target ) === 1 ;
}
