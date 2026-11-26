<?php

namespace oihana\robots\helpers;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class RobotsCrawlDelayLineTest extends TestCase
{
    public function testAWholeNumber() :void
    {
        $this->assertSame( 'Crawl-delay: 10' , robotsCrawlDelayLine( 10 ) ) ;
        $this->assertSame( 'Crawl-delay: 10' , robotsCrawlDelayLine( ' 10 ' ) ) ;
        $this->assertSame( 'Crawl-delay: 0' , robotsCrawlDelayLine( 0 ) ) ;
    }

    public function testADecimal() :void
    {
        $this->assertSame( 'Crawl-delay: 0.5' , robotsCrawlDelayLine( 0.5 ) ) ;
        $this->assertSame( 'Crawl-delay: 2.5' , robotsCrawlDelayLine( '2.5' ) ) ;
    }

    public function testWhatIsNotANumberOfSecondsIsRefused() :void
    {
        foreach ( [ '' , 'ten' , '-1' , '10s' , "10\nDisallow: /" , '1,5' ] as $delay )
        {
            try
            {
                robotsCrawlDelayLine( $delay ) ;
                $refused = false ;
            }
            catch ( InvalidArgumentException )
            {
                $refused = true ;
            }

            $this->assertTrue( $refused , $delay ) ;
        }
    }
}
