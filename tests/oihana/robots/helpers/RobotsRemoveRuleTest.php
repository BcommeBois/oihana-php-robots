<?php

namespace oihana\robots\helpers;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class RobotsRemoveRuleTest extends TestCase
{
    public function testItsLineAndNothingElse() :void
    {
        $text = (string) file_get_contents( __DIR__ . '/../../../fixtures/robots.txt' ) ;

        $this->assertSame
        (
            str_replace( "Allow: /wp-admin/admin-ajax.php\n" , '' , $text ) ,
            robotsRemoveRule( $text , 0 , 'ALLOW' , '/wp-admin/admin-ajax.php' )
        ) ;
    }

    public function testWrittenTwiceBothGo() :void
    {
        $this->assertSame( "User-agent: ABot\nDisallow: /b/\n" , robotsRemoveRule( "User-agent: ABot\nDisallow: /a/\nDisallow: /b/\ndisallow: /a/ # again\n" , 0 , 'disallow' , '/a/' ) ) ;
    }

    public function testTheSameRuleInAnotherGroupStays() :void
    {
        $text = "User-agent: ABot\nDisallow: /a/\n\nUser-agent: BBot\nDisallow: /a/\n" ;

        $this->assertSame( "User-agent: ABot\n\nUser-agent: BBot\nDisallow: /a/\n" , robotsRemoveRule( $text , 0 , 'disallow' , '/a/' ) ) ;
    }

    public function testTheValueIsComparedExactly() :void
    {
        $this->expectException( InvalidArgumentException::class ) ;

        robotsRemoveRule( "User-agent: ABot\nDisallow: /a/\n" , 0 , 'disallow' , '/a' ) ;
    }

    public function testARuleThatIsNotThereIsRefused() :void
    {
        $this->expectException( InvalidArgumentException::class ) ;

        robotsRemoveRule( "User-agent: ABot\nDisallow: /a/\n" , 0 , 'allow' , '/a/' ) ;
    }

    public function testAGroupThatIsNotThereIsRefused() :void
    {
        $this->expectException( InvalidArgumentException::class ) ;

        robotsRemoveRule( "User-agent: ABot\nDisallow: /a/\n" , 1 , 'disallow' , '/a/' ) ;
    }
}
