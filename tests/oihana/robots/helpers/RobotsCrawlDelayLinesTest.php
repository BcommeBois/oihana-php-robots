<?php

namespace oihana\robots\helpers;

use PHPUnit\Framework\TestCase;

final class RobotsCrawlDelayLinesTest extends TestCase
{
    public function testEveryCrawlDelayOfTheGroup() :void
    {
        $text = "User-agent: ABot\nCrawl-delay: 10\nDisallow: /tmp/\ncrawl-DELAY: 5 # again\n\nUser-agent: BBot\nCrawl-delay: 1\n" ;

        $this->assertSame( [ 2 , 4 ] , robotsCrawlDelayLines( $text , robotsGroups( $text )[ 0 ] ) ) ;
        $this->assertSame( [ 7 ] , robotsCrawlDelayLines( $text , robotsGroups( $text )[ 1 ] ) ) ;
    }

    public function testNoneInTheGroup() :void
    {
        $text = "User-agent: ABot\nDisallow: /tmp/\n" ;

        $this->assertSame( [] , robotsCrawlDelayLines( $text , robotsGroups( $text )[ 0 ] ) ) ;
    }
}
