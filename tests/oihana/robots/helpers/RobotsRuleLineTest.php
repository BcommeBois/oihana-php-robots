<?php

namespace oihana\robots\helpers;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class RobotsRuleLineTest extends TestCase
{
    public function testTheFieldIsWrittenWithACapital() :void
    {
        $this->assertSame( 'Disallow: /wp-json/' , robotsRuleLine( 'disallow' , '/wp-json/' ) ) ;
        $this->assertSame( 'Allow: /wp-admin/admin-ajax.php' , robotsRuleLine( ' ALLOW ' , ' /wp-admin/admin-ajax.php ' ) ) ;
    }

    public function testAnEmptyValue() :void
    {
        $this->assertSame( 'Disallow:' , robotsRuleLine( 'disallow' , '' ) ) ;
    }

    public function testPatternsAreWrittenAsGiven() :void
    {
        $this->assertSame( 'Disallow: /*?s=' , robotsRuleLine( 'disallow' , '/*?s=' ) ) ;
        $this->assertSame( 'Disallow: /x$' , robotsRuleLine( 'disallow' , '/x$' ) ) ;
    }

    public function testAnotherFieldIsRefused() :void
    {
        $this->expectException( InvalidArgumentException::class ) ;

        robotsRuleLine( 'crawl-delay' , '10' ) ;
    }

    public function testALineBreakIsRefused() :void
    {
        foreach ( [ "/a/\nUser-agent: *" , "/a/\rb" ] as $value )
        {
            try
            {
                robotsRuleLine( 'disallow' , $value ) ;
                $refused = false ;
            }
            catch ( InvalidArgumentException )
            {
                $refused = true ;
            }

            $this->assertTrue( $refused , $value ) ;
        }
    }

    public function testAHashIsRefused() :void
    {
        $this->expectException( InvalidArgumentException::class ) ;

        robotsRuleLine( 'disallow' , '/a/#b' ) ;
    }
}
