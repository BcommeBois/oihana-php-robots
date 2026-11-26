<?php

namespace oihana\robots\helpers ;

use InvalidArgumentException ;

use function in_array ;
use function preg_match ;
use function sprintf ;
use function strtolower ;
use function trim ;
use function ucfirst ;

/**
 * Writes one rule of a `robots.txt` group: `Allow: <path>` or `Disallow: <path>`.
 *
 * The field is written with its first letter in upper case, as most files write it, whatever
 * case it is given in. The value is written as given, without the blanks around it, and is
 * refused when it holds a line break or a `#`: one would write a line of its own into the file,
 * the other would turn the rest of the value into a comment. An empty value is a rule too: an
 * empty `Disallow` allows everything.
 *
 * @param string $field `allow` or `disallow`, in any case.
 * @param string $value The path, or path pattern, of the rule.
 *
 * @return string The line, without its line ending.
 *
 * @throws InvalidArgumentException When the field is neither `allow` nor `disallow`, or the value
 *                                  holds a line break or a `#`.
 *
 * @example
 * ```php
 * use function oihana\robots\helpers\robotsRuleLine;
 *
 * robotsRuleLine( 'disallow' , '/wp-json/' ) ; // 'Disallow: /wp-json/'
 * ```
 *
 * @package oihana\robots\helpers
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.1.0
 */
function robotsRuleLine( string $field , string $value ) :string
{
    $field = strtolower( trim( $field ) ) ;
    $value = trim( $value ) ;

    if ( !in_array( $field , [ 'allow' , 'disallow' ] , true ) )
    {
        throw new InvalidArgumentException( sprintf( 'A robots.txt rule is an allow or a disallow, not "%s".' , $field ) ) ;
    }

    if ( preg_match( '/[\r\n#]/' , $value ) )
    {
        throw new InvalidArgumentException( sprintf( 'A robots.txt rule cannot hold a line break or a "#": "%s".' , $value ) ) ;
    }

    return $value === '' ? ucfirst( $field ) . ':' : ucfirst( $field ) . ': ' . $value ;
}
