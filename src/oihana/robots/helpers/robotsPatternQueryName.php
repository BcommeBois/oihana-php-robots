<?php

namespace oihana\robots\helpers ;

use function preg_match ;

/**
 * Finds the name of the parameter a rule reaches right after the `?`.
 *
 * `/*?session=` reaches `session` only when it comes first in the query: `?page=2&session=3`
 * escapes it, and `/*&session=` is the rule that reaches that one. The name says which addresses
 * to look for among those that escape.
 *
 * @param string $value The value of the rule.
 *
 * @return string|null The name, `session`; null when the value has no `?`, or nothing after it.
 *
 * @example
 * ```php
 * use function oihana\robots\helpers\robotsPatternQueryName;
 *
 * robotsPatternQueryName( '/*?session=' ) ; // 'session'
 * robotsPatternQueryName( '/private/' ) ;   // null
 * ```
 *
 * @package oihana\robots\helpers
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.1.0
 */
function robotsPatternQueryName( string $value ) :?string
{
    return preg_match( '/\?([^=&*$]+)/' , $value , $match ) === 1 ? $match[ 1 ] : null ;
}
