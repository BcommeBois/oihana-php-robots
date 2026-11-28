<?php

namespace oihana\robots\helpers;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class RobotsRuleMatchesTest extends TestCase
{
    /**
     * @return array<string, array{0: string, 1: string, 2: bool}>
     */
    public static function cases() :array
    {
        return
        [
            'the start of the address'        => [ '/private/'          , '/private/a/b'              , true  ] ,
            'not its middle'                  => [ '/private/'          , '/fr/private/'              , false ] ,
            'a prefix without its slash'      => [ '/private'           , '/privatefoo'               , true  ] ,
            '* in the middle'                 => [ '/*?session='        , '/shop/a?session=3'         , true  ] ,
            '* over nothing'                  => [ '/shop*?session='    , '/shop?session=3'           , true  ] ,
            'a parameter after another'       => [ '/*?session='        , '/shop/a?page=2&session=3'  , false ] ,
            'the rule for it'                 => [ '/*&session='        , '/shop/a?page=2&session=3'  , true  ] ,
            '* at the head'                   => [ '*.pdf'              , '/a/b.pdf'                  , true  ] ,
            '$ anchors the end'               => [ '/*.pdf$'            , '/a/b.pdf'                  , true  ] ,
            '$ refuses what follows'          => [ '/*.pdf$'            , '/a/b.pdf?x=1'              , false ] ,
            '? is itself'                     => [ '/?s'                , '/as'                       , false ] ,
            '. is itself'                     => [ '/a.b'               , '/axb'                      , false ] ,
            'a parameter of a page'           => [ '/*?ajax='           , '/page/2/?ajax=1'           , true  ] ,
            'an empty value reaches nothing'  => [ ''                   , '/'                         , false ] ,
            'the whole site'                  => [ '/'                  , '/anything?x'               , true  ] ,
            'a % is not decoded'              => [ '/a%20b'             , '/a b'                      , false ] ,
        ] ;
    }

    #[DataProvider('cases')]
    public function testTheRule( string $value , string $target , bool $reached ) :void
    {
        $this->assertSame( $reached , robotsRuleMatches( $value , $target ) ) ;
    }
}
