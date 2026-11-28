<?php

namespace oihana\robots\helpers ;

use function in_array ;

/**
 * Gives the rules of the `*` groups of a `robots.txt` that a robot's own groups do not carry.
 *
 * A robot that finds a group of its own ignores every `*` group: a general rule missing from its
 * group no longer applies to it. When the general rules sit in two `*` groups, one written by a
 * plugin, forgetting the second reopens to the robot what it closes. Every `*` group is read
 * ({@see robotsStarRules()}), and a rule in any of the robot's groups counts as carried.
 *
 * @param list<array<string, mixed>> $groups The groups, from {@see robotsGroups()}.
 * @param string                     $agent  The robot, compared without regard to case.
 *
 * @return list<array{field: string, value: string}> The rules missing, in the order of the file.
 *                                                   Empty when the robot has no group of its own:
 *                                                   it follows the `*` groups then.
 *
 * @example
 * ```php
 * use function oihana\robots\helpers\robotsGroups;
 * use function oihana\robots\helpers\robotsMissingStarRules;
 *
 * $groups = robotsGroups( "User-agent: *\nDisallow: /a/\nDisallow: /b/\n\nUser-agent: ExampleBot\nDisallow: /a/\n" ) ;
 *
 * robotsMissingStarRules( $groups , 'ExampleBot' ) ; // [ [ 'field' => 'disallow' , 'value' => '/b/' ] ]
 * ```
 *
 * @package oihana\robots\helpers
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.1.0
 */
function robotsMissingStarRules( array $groups , string $agent ) :array
{
    $own = robotsGroupsFor( $groups , $agent , false ) ;

    if( $own === [] )
    {
        return [] ;
    }

    $carried = [] ;

    foreach( $own as $place )
    {
        foreach( $groups[ $place ][ 'rules' ] as $rule )
        {
            $carried[] = $rule[ 'field' ] . ':' . $rule[ 'value' ] ;
        }
    }

    $missing = [] ;

    foreach( robotsStarRules( $groups ) as $rule )
    {
        if( !in_array( $rule[ 'field' ] . ':' . $rule[ 'value' ] , $carried , true ) )
        {
            $missing[] = $rule ;
        }
    }

    return $missing ;
}
