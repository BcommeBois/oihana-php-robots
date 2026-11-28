<?php

namespace oihana\robots\helpers ;

use function in_array ;

/**
 * Gives every rule of every `*` group of a `robots.txt`, in the order of the file, each once.
 *
 * What a group written for one robot has to carry: a robot ignores the `*` groups as soon as it
 * has a group of its own. Every `*` group, not the first: a plugin often writes its own.
 *
 * @param list<array<string, mixed>> $groups The groups, from {@see robotsGroups()}.
 *
 * @return list<array{field: string, value: string}> The rules; empty without a `*` group.
 *
 * @example
 * ```php
 * use function oihana\robots\helpers\robotsGroups;
 * use function oihana\robots\helpers\robotsStarRules;
 *
 * robotsStarRules( robotsGroups( "User-agent: *\nDisallow: /a/\n\nUser-agent: *\nDisallow: /b/\n" ) ) ;
 * // [ [ 'field' => 'disallow' , 'value' => '/a/' ] , [ 'field' => 'disallow' , 'value' => '/b/' ] ]
 * ```
 *
 * @package oihana\robots\helpers
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.1.0
 */
function robotsStarRules( array $groups ) :array
{
    $keys  = [] ;
    $rules = [] ;

    foreach( robotsGroupsFor( $groups , '*' , false ) as $place )
    {
        foreach( $groups[ $place ][ 'rules' ] as $rule )
        {
            $key = $rule[ 'field' ] . ':' . $rule[ 'value' ] ;

            if( !in_array( $key , $keys , true ) )
            {
                $keys[]  = $key ;
                $rules[] = [ 'field' => $rule[ 'field' ] , 'value' => $rule[ 'value' ] ] ;
            }
        }
    }

    return $rules ;
}
