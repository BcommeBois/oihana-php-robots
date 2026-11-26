<?php

namespace oihana\robots\helpers ;

use InvalidArgumentException ;

use function count ;
use function end ;
use function in_array ;
use function sprintf ;
use function strtolower ;
use function trim ;

/**
 * Adds rules to a group of a `robots.txt` text, and leaves every other byte as it was.
 *
 * The rules go right after the group's last rule, or after its last line when it has none, in
 * the order given. A rule the group already has — the same field, without regard to case, and the
 * same path — is not written again, nor is a rule given twice. The group keeps everything else,
 * its `Crawl-delay` among them.
 *
 * @param string                                    $text  The contents of a `robots.txt` file.
 * @param int                                       $group The group's place in the list of
 *                                                         {@see robotsGroups()}, from 0.
 * @param list<array{field: string, value: string}> $rules The rules: `allow` or `disallow`, and the path.
 *
 * @return string The text with the rules added; the text itself when the group has them all.
 *
 * @throws InvalidArgumentException When there is no such group, or a rule is not one (see
 *                                  {@see robotsRuleLine()}).
 *
 * @example
 * ```php
 * use function oihana\robots\helpers\robotsAddRules;
 *
 * robotsAddRules( "User-agent: ExampleBot\nCrawl-delay: 10\n" , 0 , [ [ 'field' => 'disallow' , 'value' => '/wp-json/' ] ] ) ;
 * // "User-agent: ExampleBot\nCrawl-delay: 10\nDisallow: /wp-json/\n"
 * ```
 *
 * @package oihana\robots\helpers
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.1.0
 */
function robotsAddRules( string $text , int $group , array $rules ) :string
{
    $groups = robotsGroups( $text ) ;

    if ( !isset( $groups[ $group ] ) )
    {
        throw new InvalidArgumentException( sprintf( 'No group %d in this robots.txt: it has %d.' , $group , count( $groups ) ) ) ;
    }

    $found = $groups[ $group ] ;
    $there = [] ;

    foreach ( $found[ 'rules' ] as $rule )
    {
        $there[] = strtolower( $rule[ 'field' ] ) . ':' . $rule[ 'value' ] ;
    }

    $lines = [] ;

    foreach ( $rules as $rule )
    {
        $line = robotsRuleLine( $rule[ 'field' ] , $rule[ 'value' ] ) ;
        $key  = strtolower( trim( $rule[ 'field' ] ) ) . ':' . trim( $rule[ 'value' ] ) ;

        if ( !in_array( $key , $there , true ) )
        {
            $there[] = $key ;
            $lines[] = $line ;
        }
    }

    $after = $found[ 'rules' ] === [] ? end( $found[ 'lines' ] ) : end( $found[ 'rules' ] )[ 'line' ] ;

    return robotsInsertLines( $text , (int) $after , $lines ) ;
}
