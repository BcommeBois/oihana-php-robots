<?php

namespace oihana\robots\helpers;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class RobotsRemoveLinesTest extends TestCase
{
    public function testOneLine() :void
    {
        $this->assertSame( "User-agent: *\nDisallow: /b/\n" , robotsRemoveLines( "User-agent: *\nDisallow: /a/\nDisallow: /b/\n" , [ 2 ] ) ) ;
    }

    public function testSeveralLinesFromOneReading() :void
    {
        $this->assertSame( "1\n3\n5\n" , robotsRemoveLines( "1\n2\n3\n4\n5\n" , [ 4 , 2 ] ) ) ;
    }

    public function testTheLastLineWithoutEnding() :void
    {
        $this->assertSame( "User-agent: *\r\n" , robotsRemoveLines( "User-agent: *\r\nDisallow: /a/" , [ 2 ] ) ) ;
    }

    public function testNothingToRemove() :void
    {
        $this->assertSame( "a\n" , robotsRemoveLines( "a\n" , [] ) ) ;
    }

    public function testALineThatIsNotThereIsRefused() :void
    {
        foreach ( [ [ 0 ] , [ 3 ] , [ 1 , 3 ] ] as $numbers )
        {
            try
            {
                robotsRemoveLines( "a\nb\n" , $numbers ) ;
                $refused = false ;
            }
            catch ( InvalidArgumentException )
            {
                $refused = true ;
            }

            $this->assertTrue( $refused , implode( ',' , $numbers ) ) ;
        }
    }

    public function testALineGivenTwiceIsRefused() :void
    {
        $this->expectException( InvalidArgumentException::class ) ;

        robotsRemoveLines( "a\nb\n" , [ 1 , 1 ] ) ;
    }
}
