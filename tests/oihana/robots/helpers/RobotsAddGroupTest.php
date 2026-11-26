<?php

namespace oihana\robots\helpers;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class RobotsAddGroupTest extends TestCase
{
    public function testAGroupAtTheEndAfterABlankLine() :void
    {
        $text = (string) file_get_contents( __DIR__ . '/../../../fixtures/robots.txt' ) ;

        $this->assertSame
        (
            $text . "\nUser-agent: NewBot\nCrawl-delay: 10\nDisallow: /wp-json/\n" ,
            robotsAddGroup( $text , 'NewBot' , [ [ 'field' => 'disallow' , 'value' => '/wp-json/' ] ] , 10 )
        ) ;
    }

    public function testNoSecondBlankLine() :void
    {
        $this->assertSame( "User-agent: *\n\nUser-agent: NewBot\n" , robotsAddGroup( "User-agent: *\n\n" , 'NewBot' ) ) ;
    }

    public function testInAnEmptyText() :void
    {
        $this->assertSame( "User-agent: NewBot\nDisallow: /\n" , robotsAddGroup( '' , 'NewBot' , [ [ 'field' => 'disallow' , 'value' => '/' ] ] ) ) ;
    }

    public function testSeveralRobotsAndTheRulesOfTheStarGroupsCopiedByTheCaller() :void
    {
        $text   = (string) file_get_contents( __DIR__ . '/../../../fixtures/robots.txt' ) ;
        $groups = robotsGroups( $text ) ;
        $rules  = [] ;

        foreach ( robotsGroupsFor( $groups , '*' , false ) as $place )
        {
            foreach ( $groups[ $place ][ 'rules' ] as $rule )
            {
                $rules[] = $rule ;
            }
        }

        $rules[] = [ 'field' => 'disallow' , 'value' => '/wp-json/' ] ;

        $this->assertSame
        (
            $text . "\nUser-agent: NewBot\nUser-agent: OtherBot\nDisallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\nDisallow: /wp-content/uploads/exports/\nDisallow: /wp-json/\n" ,
            robotsAddGroup( $text , [ 'NewBot' , 'OtherBot' ] , $rules )
        ) ;
    }

    public function testARuleGivenTwiceIsWrittenOnce() :void
    {
        $rule = [ 'field' => 'disallow' , 'value' => '/a/' ] ;

        $this->assertSame( "User-agent: NewBot\nDisallow: /a/\n" , robotsAddGroup( '' , 'NewBot' , [ $rule , $rule , [ 'field' => 'DISALLOW' , 'value' => ' /a/ ' ] ] ) ) ;
    }

    public function testTheTextsLineEndingAndALastLineWithoutOne() :void
    {
        $this->assertSame( "User-agent: *\r\nDisallow: /tmp/\r\n\r\nUser-agent: NewBot\r\n" , robotsAddGroup( "User-agent: *\r\nDisallow: /tmp/" , 'NewBot' ) ) ;
    }

    public function testWhatIsNotAGroupIsRefused() :void
    {
        foreach
        (
            [
                'no robot'       => fn() => robotsAddGroup( '' , [] ) ,
                'an empty name'  => fn() => robotsAddGroup( '' , ' ' ) ,
                'a line break'   => fn() => robotsAddGroup( '' , "NewBot\nDisallow: /" ) ,
                'a hash'         => fn() => robotsAddGroup( '' , 'New#Bot' ) ,
                'not a rule'     => fn() => robotsAddGroup( '' , 'NewBot' , [ [ 'field' => 'noindex' , 'value' => '/' ] ] ) ,
                'not a delay'    => fn() => robotsAddGroup( '' , 'NewBot' , [] , 'soon' ) ,
            ]
            as $case => $add
        )
        {
            try
            {
                $add() ;
                $refused = false ;
            }
            catch ( InvalidArgumentException )
            {
                $refused = true ;
            }

            $this->assertTrue( $refused , $case ) ;
        }
    }
}
