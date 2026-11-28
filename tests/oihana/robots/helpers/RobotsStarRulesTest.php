<?php

namespace oihana\robots\helpers;

use PHPUnit\Framework\TestCase;

final class RobotsStarRulesTest extends TestCase
{
    public function testEveryStarGroupInTheOrderOfTheFile() :void
    {
        $this->assertSame
        (
            [
                [ 'field' => 'disallow' , 'value' => '/wp-admin/' ] ,
                [ 'field' => 'allow'    , 'value' => '/wp-admin/admin-ajax.php' ] ,
                [ 'field' => 'disallow' , 'value' => '/wp-content/uploads/exports/' ] ,
            ] ,
            robotsStarRules( robotsGroups( (string) file_get_contents( __DIR__ . '/../../../fixtures/robots.txt' ) ) )
        ) ;
    }

    public function testARuleOfTwoStarGroupsOnce() :void
    {
        $this->assertSame( [ [ 'field' => 'disallow' , 'value' => '/a/' ] ] , robotsStarRules( robotsGroups( "User-agent: *\nDisallow: /a/\n\nUser-agent: *\nDisallow: /a/\n" ) ) ) ;
    }

    public function testNoStarGroup() :void
    {
        $this->assertSame( [] , robotsStarRules( robotsGroups( "User-agent: ExampleBot\nDisallow: /\n" ) ) ) ;
    }
}
