<?php

namespace oihana\robots\helpers;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class RobotsRemoveGroupsTest extends TestCase
{
    private static function text() :string
    {
        return (string) file_get_contents( __DIR__ . '/../../../fixtures/robots.txt' ) ;
    }

    /**
     * The fixture without the given lines, from 1.
     */
    private static function without( int ...$numbers ) :string
    {
        $out = '' ;

        foreach ( robotsLines( self::text() ) as $index => [ $contents , $ending ] )
        {
            if ( !in_array( $index + 1 , $numbers , true ) )
            {
                $out .= $contents . $ending ;
            }
        }

        return $out ;
    }

    public function testAGroupInTheMiddle() :void
    {
        $this->assertSame( self::without( 8 , 9 , 10 ) , robotsRemoveGroups( self::text() , [ 1 ] ) ) ;
    }

    public function testTheLastGroup() :void
    {
        $this->assertSame( self::without( 16 , 17 , 18 ) , robotsRemoveGroups( self::text() , [ 3 ] ) ) ;
    }

    public function testTheCommentAboveAGroupStays() :void
    {
        $after = robotsRemoveGroups( self::text() , [ 2 ] ) ;

        $this->assertSame( self::without( 13 , 14 ) , $after ) ;
        $this->assertStringContainsString( "#Export Plugin Rule\n" , $after ) ;
    }

    public function testTwoGroupsInOneCallOneRightAfterTheOther() :void
    {
        // Groups 2 and 3 follow each other: read once, the right ones go, and group 0 and 1 stay.

        $after = robotsRemoveGroups( self::text() , [ 3 , 2 ] ) ;

        $this->assertSame( self::without( 13 , 14 , 16 , 17 , 18 ) , $after ) ;
        $this->assertSame( [ [ '*' ] , [ 'ExampleBot' ] ] , array_column( robotsGroups( $after ) , 'agents' ) ) ;
    }

    public function testEveryGroupOfARobot() :void
    {
        $text  = "User-agent: ABot\nDisallow: /a/\n\nUser-agent: *\nDisallow: /b/\n\nUser-agent: abot\nDisallow: /c/\n" ;
        $after = robotsRemoveGroups( $text , robotsGroupsFor( robotsGroups( $text ) , 'ABot' , false ) ) ;

        $this->assertSame( "\nUser-agent: *\nDisallow: /b/\n\n" , $after ) ;
    }

    public function testNothingToRemove() :void
    {
        $this->assertSame( self::text() , robotsRemoveGroups( self::text() , [] ) ) ;
    }

    public function testAPlaceGivenTwiceIsRefusedAndNothingRemoved() :void
    {
        $this->expectException( InvalidArgumentException::class ) ;

        robotsRemoveGroups( self::text() , [ 1 , 2 , 1 ] ) ;
    }

    public function testAPlaceThatIsNotAGroupIsRefused() :void
    {
        foreach ( [ [ 4 ] , [ -1 ] , [ 0 , 4 ] ] as $places )
        {
            try
            {
                robotsRemoveGroups( self::text() , $places ) ;
                $refused = false ;
            }
            catch ( InvalidArgumentException )
            {
                $refused = true ;
            }

            $this->assertTrue( $refused , implode( ',' , $places ) ) ;
        }
    }
}
