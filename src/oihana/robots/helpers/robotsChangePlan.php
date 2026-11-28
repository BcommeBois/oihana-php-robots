<?php

namespace oihana\robots\helpers ;

use InvalidArgumentException ;

use function array_merge ;
use function array_unique ;
use function array_values ;
use function count ;
use function implode ;
use function in_array ;
use function sprintf ;
use function strcasecmp ;
use function strtolower ;
use function trim ;

/**
 * Works out what to write in a `robots.txt` for one robot, before anything is written: its new
 * text, and what goes into it.
 *
 * The robot has no group of its own: one is added at the end, carrying first every rule of every
 * `*` group — a robot that finds a group of its own ignores them — then the rules asked for.
 *
 * It has one: the rules go into it, after the `*` rules it lacks ({@see robotsMissingStarRules()}),
 * and its `Crawl-delay` stays unless one is given. A rule any of its groups already has is not
 * written again. With several groups of its own, the first it holds alone takes them: a robot
 * follows all its groups together.
 *
 * Refused: `*` (the general rules are not a robot's), and a robot whose every group is shared
 * with other robots — a rule added would reach them too.
 *
 * Every other byte of the text stays: the lines are inserted with {@see robotsAddGroup()},
 * {@see robotsAddRules()} and {@see robotsSetCrawlDelay()}.
 *
 * @param string                                    $text       The `robots.txt` as read.
 * @param string                                    $agent      The robot.
 * @param list<array{field: string, value: string}> $rules      The rules asked for.
 * @param null|string                               $crawlDelay The `Crawl-delay` asked for, or null.
 *
 * @return array{
 *     text: string,
 *     created: bool,
 *     ownGroups: int,
 *     copied: list<array{field: string, value: string}>,
 *     added: list<array{field: string, value: string}>,
 *     already: list<array{field: string, value: string}>,
 *     crawlDelay: array{from: ?string, to: ?string}
 * } The new text; whether the group is new; how many groups the robot had; the `*` rules copied;
 *   the rules asked for that are written, and those it already had; the delay before and after.
 *
 * @throws InvalidArgumentException When the robot is `*` or empty, its groups are all shared, or
 *                                  a rule or the delay cannot be written.
 *
 * @example
 * ```php
 * use function oihana\robots\helpers\robotsChangePlan;
 *
 * $text = "User-agent: *\nDisallow: /wp-admin/\n\nUser-agent: *\nDisallow: /exports/\n" ;
 * $plan = robotsChangePlan( $text , 'ExampleBot' , [ [ 'field' => 'disallow' , 'value' => '/private/' ] ] , '10' ) ;
 *
 * $plan[ 'created' ] ; // true
 * $plan[ 'text' ] ;    // ... "User-agent: ExampleBot\nCrawl-delay: 10\nDisallow: /wp-admin/\nDisallow: /exports/\nDisallow: /private/\n"
 * ```
 *
 * @package oihana\robots\helpers
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.1.0
 */
function robotsChangePlan( string $text , string $agent , array $rules , ?string $crawlDelay = null ) :array
{
    $agent = trim( $agent ) ;

    if( $agent === '' || $agent === '*' )
    {
        throw new InvalidArgumentException( 'Name a robot: the * groups hold the general rules, not a robot\'s.' ) ;
    }

    $groups = robotsGroups( $text ) ;
    $own    = robotsGroupsFor( $groups , $agent , false ) ;
    $asked  = [] ;

    foreach( $rules as $rule )
    {
        $asked[ strtolower( trim( $rule[ 'field' ] ) ) . ':' . trim( $rule[ 'value' ] ) ] = [ 'field' => strtolower( trim( $rule[ 'field' ] ) ) , 'value' => trim( $rule[ 'value' ] ) ] ;
    }

    if( $own === [] )
    {
        $copied = robotsStarRules( $groups ) ;
        $keys   = [] ;

        foreach( $copied as $rule )
        {
            $keys[] = $rule[ 'field' ] . ':' . $rule[ 'value' ] ;
        }

        $added   = [] ;
        $already = [] ;

        foreach( $asked as $key => $rule )
        {
            if( in_array( $key , $keys , true ) )
            {
                $already[] = $rule ;
            }
            else
            {
                $added[] = $rule ;
            }
        }

        return
        [
            'text'       => robotsAddGroup( $text , $agent , array_merge( $copied , $added ) , $crawlDelay ) ,
            'created'    => true ,
            'ownGroups'  => 0 ,
            'copied'     => $copied ,
            'added'      => $added ,
            'already'    => $already ,
            'crawlDelay' => [ 'from' => null , 'to' => $crawlDelay ] ,
        ] ;
    }

    $target = null ;
    $others = [] ;

    foreach( $own as $place )
    {
        $alone = true ;

        foreach( $groups[ $place ][ 'agents' ] as $name )
        {
            if( strcasecmp( $name , $agent ) !== 0 )
            {
                $alone    = false ;
                $others[] = $name ;
            }
        }

        if( $alone )
        {
            $target = $place ;
            break ;
        }
    }

    if( $target === null )
    {
        throw new InvalidArgumentException( sprintf
        (
            '%s has no group of its own: it shares it with %s, and a rule added would reach them too.' ,
            $agent ,
            implode( ', ' , array_values( array_unique( $others ) ) )
        ) ) ;
    }

    $carried = [] ;

    foreach( $own as $place )
    {
        foreach( $groups[ $place ][ 'rules' ] as $rule )
        {
            $carried[] = $rule[ 'field' ] . ':' . $rule[ 'value' ] ;
        }
    }

    $copied  = robotsMissingStarRules( $groups , $agent ) ;
    $added   = [] ;
    $already = [] ;

    foreach( $copied as $rule )
    {
        $carried[] = $rule[ 'field' ] . ':' . $rule[ 'value' ] ;
    }

    foreach( $asked as $key => $rule )
    {
        if( in_array( $key , $carried , true ) )
        {
            $already[] = $rule ;
        }
        else
        {
            $added[] = $rule ;
        }
    }

    $new  = robotsAddRules( $text , $target , array_merge( $copied , $added ) ) ;
    $from = $groups[ $target ][ 'crawlDelay' ][ 'value' ] ?? null ;

    if( $crawlDelay !== null )
    {
        $new = robotsSetCrawlDelay( $new , $target , $crawlDelay ) ;
    }

    return
    [
        'text'       => $new ,
        'created'    => false ,
        'ownGroups'  => count( $own ) ,
        'copied'     => $copied ,
        'added'      => $added ,
        'already'    => $already ,
        'crawlDelay' => [ 'from' => $from , 'to' => $crawlDelay ?? $from ] ,
    ] ;
}
