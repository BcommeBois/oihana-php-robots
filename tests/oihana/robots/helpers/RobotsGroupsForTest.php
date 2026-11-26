<?php

namespace oihana\robots\helpers;

use PHPUnit\Framework\TestCase;

final class RobotsGroupsForTest extends TestCase
{
    private static function fixtureGroups() :array
    {
        return robotsGroups( (string) file_get_contents( __DIR__ . '/../../../fixtures/robots.txt' ) ) ;
    }

    public function testTheGroupOfItsOwn() :void
    {
        $this->assertSame( [ 1 ] , robotsGroupsFor( self::fixtureGroups() , 'ExampleBot' ) ) ;
    }

    public function testTheNameIsComparedWithoutRegardToCase() :void
    {
        $this->assertSame( [ 1 ] , robotsGroupsFor( self::fixtureGroups() , ' examplebot ' ) ) ;
    }

    public function testAGroupOfSeveralRobots() :void
    {
        $this->assertSame( [ 3 ] , robotsGroupsFor( self::fixtureGroups() , 'BBot' ) ) ;
    }

    public function testEveryStarGroupWhenNoneNamesTheRobot() :void
    {
        $this->assertSame( [ 0 , 2 ] , robotsGroupsFor( self::fixtureGroups() , 'OtherBot' ) ) ;
    }

    public function testNothingWhenNoneNamesTheRobotAndTheStarIsNotAsked() :void
    {
        $this->assertSame( [] , robotsGroupsFor( self::fixtureGroups() , 'OtherBot' , false ) ) ;
    }

    public function testTheStarGroupsAsked() :void
    {
        $this->assertSame( [ 0 , 2 ] , robotsGroupsFor( self::fixtureGroups() , '*' , false ) ) ;
    }

    public function testEveryGroupOfARobotNamedTwice() :void
    {
        $groups = robotsGroups( "User-agent: ExampleBot\nDisallow: /a/\n\nUser-agent: *\nDisallow: /b/\n\nUser-agent: EXAMPLEBOT\nDisallow: /c/\n" ) ;

        $this->assertSame( [ 0 , 2 ] , robotsGroupsFor( $groups , 'ExampleBot' ) ) ;
    }

    public function testNoGroupAtAll() :void
    {
        $this->assertSame( [] , robotsGroupsFor( [] , 'ExampleBot' ) ) ;
    }
}
