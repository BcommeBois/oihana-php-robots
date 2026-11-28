<?php

namespace oihana\robots\helpers;

use PHPUnit\Framework\TestCase;

final class RobotsMissingStarRulesTest extends TestCase
{
    private const string TEXT = "User-agent: *\nDisallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\n\n"
                              . "User-agent: ExampleBot\nCrawl-delay: 10\nDisallow: /wp-admin/\nDisallow: /tmp/\n\n"
                              . "#Export Plugin Rule\nUser-agent: *\nDisallow: /wp-content/uploads/exports/\n" ;

    public function testTheRulesOfBothStarGroupsItLacks() :void
    {
        $this->assertSame
        (
            [
                [ 'field' => 'allow'    , 'value' => '/wp-admin/admin-ajax.php' ] ,
                [ 'field' => 'disallow' , 'value' => '/wp-content/uploads/exports/' ] ,
            ] ,
            robotsMissingStarRules( robotsGroups( self::TEXT ) , 'examplebot' )
        ) ;
    }

    public function testNothingForARobotWithoutAGroupOfItsOwn() :void
    {
        $this->assertSame( [] , robotsMissingStarRules( robotsGroups( self::TEXT ) , 'OtherBot' ) ) ;
    }

    public function testNothingWhenItCarriesThemAll() :void
    {
        $this->assertSame( [] , robotsMissingStarRules( robotsGroups( "User-agent: *\nDisallow: /a/\n\nUser-agent: ExampleBot\nDisallow: /a/\nDisallow: /\n" ) , 'ExampleBot' ) ) ;
    }

    public function testARuleInAnotherGroupOfTheSameRobotCounts() :void
    {
        $text = "User-agent: *\nDisallow: /a/\nDisallow: /b/\n\nUser-agent: ExampleBot\nDisallow: /a/\n\nUser-agent: ExampleBot\nDisallow: /b/\n" ;

        $this->assertSame( [] , robotsMissingStarRules( robotsGroups( $text ) , 'ExampleBot' ) ) ;
    }
}
