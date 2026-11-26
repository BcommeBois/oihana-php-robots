<?php

namespace oihana\robots\helpers ;

use InvalidArgumentException ;

use function count ;
use function in_array ;
use function is_string ;
use function preg_match ;
use function sprintf ;
use function trim ;

/**
 * Adds a group at the end of a `robots.txt` text, and leaves every other byte as it was.
 *
 * The group is written as its `User-agent` lines, its `Crawl-delay` when one is given, then its
 * rules, each once, in the order given. A blank line comes before it when the text does not
 * already end with one. Nothing is copied into it: a robot that finds a group of its own ignores
 * the `*` groups, so their rules have to be among those given here when the robot must still
 * follow them — {@see robotsGroupsFor()} finds them.
 *
 * @param string                                          $text       The contents of a `robots.txt` file.
 * @param string|list<string>                             $agents     The robot, or the robots, the group is for.
 * @param list<array{field: string, value: string}>       $rules      The rules: `allow` or `disallow`, and the path.
 * @param null|int|float|string                           $crawlDelay The `Crawl-delay`, in seconds, or null for none.
 *
 * @return string The text with the group added.
 *
 * @throws InvalidArgumentException When no robot is given, a robot's name is empty or holds a
 *                                  line break or a `#`, a rule is not one (see
 *                                  {@see robotsRuleLine()}), or the delay is not a number.
 *
 * @example
 * ```php
 * use function oihana\robots\helpers\robotsAddGroup;
 *
 * robotsAddGroup( "User-agent: *\nDisallow: /tmp/\n" , 'ExampleBot' , [ [ 'field' => 'disallow' , 'value' => '/tmp/' ] ] , 10 ) ;
 * // "User-agent: *\nDisallow: /tmp/\n\nUser-agent: ExampleBot\nCrawl-delay: 10\nDisallow: /tmp/\n"
 * ```
 *
 * @package oihana\robots\helpers
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.1.0
 */
function robotsAddGroup( string $text , string|array $agents , array $rules = [] , null|int|float|string $crawlDelay = null ) :string
{
    $agents = is_string( $agents ) ? [ $agents ] : $agents ;

    if ( $agents === [] )
    {
        throw new InvalidArgumentException( 'A robots.txt group is for one robot at least.' ) ;
    }

    $lines = [] ;

    foreach ( $agents as $agent )
    {
        $agent = trim( $agent ) ;

        if ( $agent === '' || preg_match( '/[\r\n#]/' , $agent ) )
        {
            throw new InvalidArgumentException( sprintf( 'Not a robot\'s name for a robots.txt group: "%s".' , $agent ) ) ;
        }

        $lines[] = 'User-agent: ' . $agent ;
    }

    if ( $crawlDelay !== null )
    {
        $lines[] = robotsCrawlDelayLine( $crawlDelay ) ;
    }

    $written = [] ;

    foreach ( $rules as $rule )
    {
        $line = robotsRuleLine( $rule[ 'field' ] , $rule[ 'value' ] ) ;

        if ( !in_array( $line , $written , true ) )
        {
            $written[] = $line ;
        }
    }

    $read  = robotsLines( $text ) ;
    $count = count( $read ) ;

    if ( $count > 0 && trim( $read[ $count - 1 ][ 0 ] ) !== '' )
    {
        $lines = [ '' , ...$lines ] ;
    }

    return robotsInsertLines( $text , $count , [ ...$lines , ...$written ] ) ;
}
