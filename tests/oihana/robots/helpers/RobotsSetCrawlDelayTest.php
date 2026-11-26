<?php

namespace oihana\robots\helpers;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class RobotsSetCrawlDelayTest extends TestCase
{
    public function testTheValueReplacedAndNothingElse() :void
    {
        $text = (string) file_get_contents( __DIR__ . '/../../../fixtures/robots.txt' ) ;

        $this->assertSame( str_replace( "Crawl-delay: 10\n" , "Crawl-delay: 30\n" , $text ) , robotsSetCrawlDelay( $text , 1 , 30 ) ) ;
    }

    public function testTheFieldAsWrittenAndTheCommentStay() :void
    {
        $this->assertSame
        (
            "User-agent: ABot\r\n  crawl-DELAY :  0.5   # slow down\r\n" ,
            robotsSetCrawlDelay( "User-agent: ABot\r\n  crawl-DELAY :  10   # slow down\r\n" , 0 , '0.5' )
        ) ;
    }

    public function testEveryCrawlDelayOfTheGroup() :void
    {
        $this->assertSame
        (
            "User-agent: ABot\nCrawl-delay: 20\nDisallow: /\nCrawl-delay: 20\n\nUser-agent: BBot\nCrawl-delay: 1\n" ,
            robotsSetCrawlDelay( "User-agent: ABot\nCrawl-delay: 10\nDisallow: /\nCrawl-delay: 5\n\nUser-agent: BBot\nCrawl-delay: 1\n" , 0 , 20 )
        ) ;
    }

    public function testAddedAfterTheUserAgentsWhenTheGroupHasNone() :void
    {
        $text = (string) file_get_contents( __DIR__ . '/../../../fixtures/robots.txt' ) ;

        $this->assertSame( str_replace( "User-agent: BBot\n" , "User-agent: BBot\nCrawl-delay: 5\n" , $text ) , robotsSetCrawlDelay( $text , 3 , 5 ) ) ;
    }

    public function testTheSameValueChangesNothing() :void
    {
        $text = "User-agent: ABot\nCrawl-delay: 10\n" ;

        $this->assertSame( $text , robotsSetCrawlDelay( $text , 0 , 10 ) ) ;
    }

    public function testAGroupThatIsNotThereIsRefused() :void
    {
        $this->expectException( InvalidArgumentException::class ) ;

        robotsSetCrawlDelay( "User-agent: ABot\n" , 1 , 10 ) ;
    }

    public function testNotADelayIsRefused() :void
    {
        $this->expectException( InvalidArgumentException::class ) ;

        robotsSetCrawlDelay( "User-agent: ABot\nCrawl-delay: 10\n" , 0 , '10 # x' ) ;
    }
}
