<?php

namespace oihana\robots\helpers;

use PHPUnit\Framework\TestCase;

final class RobotsLinesTest extends TestCase
{
    public function testAnEmptyTextHasNoLine() :void
    {
        $this->assertSame( [] , robotsLines( '' ) ) ;
    }

    public function testEachLineKeepsItsEnding() :void
    {
        $this->assertSame
        (
            [ [ 'User-agent: *' , "\r\n" ] , [ 'Disallow: /tmp/' , "\n" ] , [ 'Allow: /' , "\r" ] , [ 'Disallow:' , '' ] ] ,
            robotsLines( "User-agent: *\r\nDisallow: /tmp/\nAllow: /\rDisallow:" )
        ) ;
    }

    public function testAnEndingAtTheEndMakesNoEmptyLine() :void
    {
        $this->assertSame( [ [ 'User-agent: *' , "\n" ] ] , robotsLines( "User-agent: *\n" ) ) ;
    }

    public function testBlankLinesAreLines() :void
    {
        $this->assertSame( [ [ 'a' , "\n" ] , [ '' , "\n" ] , [ '' , "\n" ] ] , robotsLines( "a\n\n\n" ) ) ;
    }

    public function testJoiningTheLinesGivesTheTextBack() :void
    {
        foreach
        (
            [
                (string) file_get_contents( __DIR__ . '/../../../fixtures/robots.txt' ) ,
                "User-agent: *\r\nDisallow: /tmp/\r\n\r\n" ,
                "\xEF\xBB\xBFUser-agent: *\nDisallow:" ,
                "\n" ,
                "a\r\n\nb\r" ,
            ]
            as $text
        )
        {
            $joined = '' ;

            foreach ( robotsLines( $text ) as [ $contents , $ending ] )
            {
                $joined .= $contents . $ending ;
            }

            $this->assertSame( $text , $joined ) ;
        }
    }
}
