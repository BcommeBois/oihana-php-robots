<?php

namespace oihana\robots\helpers ;

use function strcasecmp ;
use function trim ;

/**
 * Finds the groups that a robot follows, among the groups of a `robots.txt` text.
 *
 * The groups that name the robot, compared without regard to case as RFC 9309 asks. When none
 * names it, the robot follows the groups of `*` — and only then: a robot that finds a group of
 * its own ignores every `*` group. That is the trap of writing a group for one robot, whose
 * general rules have to be copied into it.
 *
 * When there are several, a robot follows them all, combined.
 *
 * @param array<int, array{agents: list<string>}> $groups  The groups, from {@see robotsGroups()}.
 * @param string                                  $agent   The robot's name: `ExampleBot`, or `*`.
 * @param bool                                    $orStar  Whether to give the `*` groups when none
 *                                                         names the robot. False gives only the
 *                                                         groups of its own.
 *
 * @return list<int> The places of those groups in the list, ascending. Empty when there is none.
 *
 * @example
 * ```php
 * use function oihana\robots\helpers\robotsGroups;
 * use function oihana\robots\helpers\robotsGroupsFor;
 *
 * $groups = robotsGroups( "User-agent: *\nDisallow: /tmp/\n\nUser-agent: ExampleBot\nDisallow: /\n" ) ;
 *
 * robotsGroupsFor( $groups , 'examplebot' ) ;        // [ 1 ]
 * robotsGroupsFor( $groups , 'OtherBot' ) ;          // [ 0 ]
 * robotsGroupsFor( $groups , 'OtherBot' , false ) ;  // []
 * ```
 *
 * @package oihana\robots\helpers
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.1.0
 */
function robotsGroupsFor( array $groups , string $agent , bool $orStar = true ) :array
{
    $agent = trim( $agent ) ;
    $own   = [] ;
    $star  = [] ;

    foreach ( $groups as $place => $group )
    {
        foreach ( $group[ 'agents' ] as $name )
        {
            if ( strcasecmp( $name , $agent ) === 0 )
            {
                $own[] = $place ;
                continue 2 ;
            }
        }

        foreach ( $group[ 'agents' ] as $name )
        {
            if ( $name === '*' )
            {
                $star[] = $place ;
                continue 2 ;
            }
        }
    }

    return $own !== [] || !$orStar ? $own : $star ;
}
