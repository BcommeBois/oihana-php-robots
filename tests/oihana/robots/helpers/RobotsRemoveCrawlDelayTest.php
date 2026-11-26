<?php

namespace oihana\robots\helpers;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class RobotsRemoveCrawlDelayTest extends TestCase
{
    public function testItsLineAndNothingElse() :void
    {
        $text = (string) file_get_contents( __DIR__ . '/../../../fixtures/robots.txt' ) ;

        $this->assertSame( str_replace( "Crawl-delay: 10\n" , '' , $text ) , robotsRemoveCrawlDelay( $text , 1 ) ) ;
    }

    public function testEveryCrawlDelayOfTheGroupTheOthersKept() :void
    {
        $this->assertSame
        (
            "User-agent: ABot\nDisallow: /\n\nUser-agent: BBot\nCrawl-delay: 1\n" ,
            robotsRemoveCrawlDelay( "User-agent: ABot\nCrawl-delay: 10\nDisallow: /\nCrawl-delay: 5\n\nUser-agent: BBot\nCrawl-delay: 1\n" , 0 )
        ) ;
    }

    public function testAGroupWithoutCrawlDelayIsRefused() :void
    {
        $this->expectException( InvalidArgumentException::class ) ;

        robotsRemoveCrawlDelay( "User-agent: ABot\nDisallow: /\n" , 0 ) ;
    }

    public function testAGroupThatIsNotThereIsRefused() :void
    {
        $this->expectException( InvalidArgumentException::class ) ;

        robotsRemoveCrawlDelay( "User-agent: ABot\nCrawl-delay: 10\n" , 1 ) ;
    }
}
