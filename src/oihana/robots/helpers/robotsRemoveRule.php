<?php

namespace oihana\robots\helpers ;

use InvalidArgumentException ;

use function count ;
use function sprintf ;
use function strtolower ;
use function trim ;

/**
 * Removes a rule from a group of a `robots.txt` text: its line, and nothing else.
 *
 * The rule is found by its field, without regard to case, and its path, exactly. Written twice in
 * the group, both lines go. The same rule in another group stays.
 *
 * @param string $text  The contents of a `robots.txt` file.
 * @param int    $group The group's place in the list of {@see robotsGroups()}, from 0.
 * @param string $field `allow` or `disallow`.
 * @param string $value The path of the rule.
 *
 * @return string The text without the rule.
 *
 * @throws InvalidArgumentException When there is no such group, or the group has no such rule.
 *
 * @example
 * ```php
 * use function oihana\robots\helpers\robotsRemoveRule;
 *
 * robotsRemoveRule( "User-agent: ExampleBot\nDisallow: /tmp/\nDisallow: /\n" , 0 , 'disallow' , '/' ) ;
 * // "User-agent: ExampleBot\nDisallow: /tmp/\n"
 * ```
 *
 * @package oihana\robots\helpers
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.1.0
 */
function robotsRemoveRule( string $text , int $group , string $field , string $value ) :string
{
    $groups = robotsGroups( $text ) ;

    if ( !isset( $groups[ $group ] ) )
    {
        throw new InvalidArgumentException( sprintf( 'No group %d in this robots.txt: it has %d.' , $group , count( $groups ) ) ) ;
    }

    $field   = strtolower( trim( $field ) ) ;
    $value   = trim( $value ) ;
    $numbers = [] ;

    foreach ( $groups[ $group ][ 'rules' ] as $rule )
    {
        if ( $rule[ 'field' ] === $field && $rule[ 'value' ] === $value )
        {
            $numbers[] = $rule[ 'line' ] ;
        }
    }

    if ( $numbers === [] )
    {
        throw new InvalidArgumentException( sprintf( 'Group %d of this robots.txt has no rule "%s: %s".' , $group , $field , $value ) ) ;
    }

    return robotsRemoveLines( $text , $numbers ) ;
}
