<?php

namespace oihana\robots\helpers ;

use function count ;

/**
 * Reads the groups of a `robots.txt` text, in the order they are written.
 *
 * A group, as RFC 9309 defines it, is one or more `User-agent` lines that follow one another,
 * then the lines that apply to those robots. A `User-agent` line that comes after such a line
 * opens a new group. Four fields belong to a group: `User-agent`, `Allow`, `Disallow` and
 * `Crawl-delay`, which the RFC leaves out but which many robots read.
 *
 * Everything else is read and left where it is: comments, blank lines, `Sitemap` (which belongs
 * to the whole file), any other field, and a rule written before the first `User-agent`, which
 * the RFC says to ignore. Each line is read by {@see robotsField()}.
 *
 * The line numbers count from 1, as an editor shows them, and are those of
 * {@see robotsLines()}. A group's place in the returned list is how the other helpers of this
 * namespace name it.
 *
 * @param string $text The contents of a `robots.txt` file.
 *
 * @return list<array{
 *     agents: list<string>,
 *     agentLines: list<int>,
 *     rules: list<array{field: string, value: string, line: int}>,
 *     crawlDelay: null|array{value: string, line: int},
 *     lines: list<int>
 * }> Each group: its robots as written; the lines of its `User-agent`; its rules, the field in
 *    lower case (`allow` or `disallow`); its first `Crawl-delay`, or null; and every line of its
 *    own, ascending. Empty when the text has no `User-agent` line.
 *
 * @example
 * ```php
 * use function oihana\robots\helpers\robotsGroups;
 *
 * robotsGroups( "User-agent: *\nDisallow: /tmp/\n\nUser-agent: ExampleBot\nCrawl-delay: 10\n" ) ;
 * // [
 * //     [ 'agents' => [ '*' ] , 'agentLines' => [ 1 ] ,
 * //       'rules' => [ [ 'field' => 'disallow' , 'value' => '/tmp/' , 'line' => 2 ] ] ,
 * //       'crawlDelay' => null , 'lines' => [ 1 , 2 ] ] ,
 * //     [ 'agents' => [ 'ExampleBot' ] , 'agentLines' => [ 4 ] , 'rules' => [] ,
 * //       'crawlDelay' => [ 'value' => '10' , 'line' => 5 ] , 'lines' => [ 4 , 5 ] ] ,
 * // ]
 * ```
 *
 * @package oihana\robots\helpers
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.1.0
 */
function robotsGroups( string $text ) :array
{
    $groups  = [] ;
    $current = -1 ;
    $members = false ; // whether the current group has a line after its User-agent lines

    foreach ( robotsLines( $text ) as $index => [ $contents ] )
    {
        $number = $index + 1 ;
        $read   = robotsField( $contents ) ;

        if ( $read === null )
        {
            continue ;
        }

        [ $field , $value ] = $read ;

        if ( $field === 'user-agent' )
        {
            if ( $current < 0 || $members )
            {
                $groups[] =
                [
                    'agents'     => [] ,
                    'agentLines' => [] ,
                    'rules'      => [] ,
                    'crawlDelay' => null ,
                    'lines'      => [] ,
                ] ;

                $current = count( $groups ) - 1 ;
                $members = false ;
            }

            $groups[ $current ][ 'agents'     ][] = $value ;
            $groups[ $current ][ 'agentLines' ][] = $number ;
            $groups[ $current ][ 'lines'      ][] = $number ;

            continue ;
        }

        if ( $current < 0 )
        {
            continue ;
        }

        if ( $field === 'allow' || $field === 'disallow' )
        {
            $groups[ $current ][ 'rules' ][] = [ 'field' => $field , 'value' => $value , 'line' => $number ] ;
            $groups[ $current ][ 'lines' ][] = $number ;

            $members = true ;
        }
        elseif ( $field === 'crawl-delay' )
        {
            $groups[ $current ][ 'crawlDelay' ] ??= [ 'value' => $value , 'line' => $number ] ;
            $groups[ $current ][ 'lines'      ][] = $number ;

            $members = true ;
        }
    }

    return $groups ;
}
