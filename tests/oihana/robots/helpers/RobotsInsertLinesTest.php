<?php

namespace oihana\robots\helpers;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class RobotsInsertLinesTest extends TestCase
{
    public function testInTheMiddle() :void
    {
        $this->assertSame
        (
            "User-agent: *\nDisallow: /a/\nDisallow: /b/\nDisallow: /tmp/\n" ,
            robotsInsertLines( "User-agent: *\nDisallow: /tmp/\n" , 1 , [ 'Disallow: /a/' , 'Disallow: /b/' ] )
        ) ;
    }

    public function testAtTheTop() :void
    {
        $this->assertSame( "# top\nUser-agent: *\n" , robotsInsertLines( "User-agent: *\n" , 0 , [ '# top' ] ) ) ;
    }

    public function testAtTheEnd() :void
    {
        $this->assertSame( "User-agent: *\nDisallow: /a/\n" , robotsInsertLines( "User-agent: *\n" , 1 , [ 'Disallow: /a/' ] ) ) ;
    }

    public function testTheTextsOwnLineEnding() :void
    {
        $this->assertSame
        (
            "User-agent: *\r\nDisallow: /a/\r\nDisallow: /tmp/\r\n" ,
            robotsInsertLines( "User-agent: *\r\nDisallow: /tmp/\r\n" , 1 , [ 'Disallow: /a/' ] )
        ) ;
    }

    public function testALastLineWithoutEndingGetsOne() :void
    {
        $this->assertSame( "User-agent: *\r\nDisallow: /tmp/\r\nDisallow: /a/\r\n" , robotsInsertLines( "User-agent: *\r\nDisallow: /tmp/" , 2 , [ 'Disallow: /a/' ] ) ) ;
    }

    public function testALastLineWithoutEndingIsLeftWhenNothingGoesAfterIt() :void
    {
        $this->assertSame( "User-agent: *\nDisallow: /a/\nDisallow: /tmp/" , robotsInsertLines( "User-agent: *\nDisallow: /tmp/" , 1 , [ 'Disallow: /a/' ] ) ) ;
    }

    public function testAnEmptyTextTakesANewLine() :void
    {
        $this->assertSame( "User-agent: *\n" , robotsInsertLines( '' , 0 , [ 'User-agent: *' ] ) ) ;
    }

    public function testNothingToInsert() :void
    {
        $this->assertSame( "User-agent: *" , robotsInsertLines( "User-agent: *" , 1 , [] ) ) ;
    }

    public function testEveryOtherLineIsKeptByteForByte() :void
    {
        $text  = (string) file_get_contents( __DIR__ . '/../../../fixtures/robots.txt' ) ;
        $after = robotsLines( robotsInsertLines( $text , 10 , [ 'Disallow: /new/' ] ) ) ;

        unset( $after[ 10 ] ) ;

        $this->assertSame( robotsLines( $text ) , array_values( $after ) ) ;
    }

    public function testALineThatIsNotThereIsRefused() :void
    {
        foreach ( [ -1 , 2 ] as $after )
        {
            try
            {
                robotsInsertLines( "User-agent: *\n" , $after , [ 'Disallow: /a/' ] ) ;
                $refused = false ;
            }
            catch ( InvalidArgumentException )
            {
                $refused = true ;
            }

            $this->assertTrue( $refused , (string) $after ) ;
        }
    }
}
