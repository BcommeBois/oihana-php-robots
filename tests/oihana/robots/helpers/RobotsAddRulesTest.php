<?php

namespace oihana\robots\helpers;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class RobotsAddRulesTest extends TestCase
{
    private static function text() :string
    {
        return (string) file_get_contents( __DIR__ . '/../../../fixtures/robots.txt' ) ;
    }

    public function testAfterTheGroupsLastRuleItsCrawlDelayKept() :void
    {
        $lines = robotsLines( self::text() ) ;

        array_splice( $lines , 10 , 0 , [ [ 'Disallow: /wp-json/' , "\n" ] ] ) ;

        $this->assertSame( implode( '' , array_map( fn( $line ) => $line[ 0 ] . $line[ 1 ] , $lines ) ) , robotsAddRules( self::text() , 1 , [ [ 'field' => 'disallow' , 'value' => '/wp-json/' ] ] ) ) ;
    }

    public function testInTheMiddleOfTheFileTheOtherGroupsUntouched() :void
    {
        $after = robotsAddRules( self::text() , 0 , [ [ 'field' => 'disallow' , 'value' => '/private/' ] , [ 'field' => 'allow' , 'value' => '/private/open/' ] ] ) ;
        $lines = robotsLines( $after ) ;

        $this->assertSame( [ 'Disallow: /private/' , "\n" ] , $lines[ 4 ] ) ;
        $this->assertSame( [ 'Allow: /private/open/' , "\n" ] , $lines[ 5 ] ) ;

        unset( $lines[ 4 ] , $lines[ 5 ] ) ;

        $this->assertSame( robotsLines( self::text() ) , array_values( $lines ) ) ;
    }

    public function testARuleTheGroupHasIsNotWrittenAgain() :void
    {
        $this->assertSame( self::text() , robotsAddRules( self::text() , 1 , [ [ 'field' => 'Disallow' , 'value' => '/tmp/' ] ] ) ) ;
    }

    public function testARuleGivenTwiceIsWrittenOnce() :void
    {
        $rule = [ 'field' => 'disallow' , 'value' => '/a/' ] ;

        $this->assertSame( "User-agent: ABot\nDisallow: /a/\n" , robotsAddRules( "User-agent: ABot\n" , 0 , [ $rule , $rule ] ) ) ;
    }

    public function testAGroupWithoutRuleTakesThemAfterItsLastLine() :void
    {
        $this->assertSame
        (
            "User-agent: ABot\nCrawl-delay: 10\nDisallow: /a/\n\n# after\n" ,
            robotsAddRules( "User-agent: ABot\nCrawl-delay: 10\n\n# after\n" , 0 , [ [ 'field' => 'disallow' , 'value' => '/a/' ] ] )
        ) ;
    }

    public function testTheSameRuleInAnotherGroupDoesNotCount() :void
    {
        $this->assertStringContainsString( "User-agent: ExampleBot\nCrawl-delay: 10\nDisallow: /tmp/\nDisallow: /wp-admin/\n" , robotsAddRules( self::text() , 1 , [ [ 'field' => 'disallow' , 'value' => '/wp-admin/' ] ] ) ) ;
    }

    public function testAGroupThatIsNotThereIsRefused() :void
    {
        $this->expectException( InvalidArgumentException::class ) ;

        robotsAddRules( self::text() , 4 , [ [ 'field' => 'disallow' , 'value' => '/a/' ] ] ) ;
    }

    public function testNotARuleIsRefused() :void
    {
        $this->expectException( InvalidArgumentException::class ) ;

        robotsAddRules( self::text() , 1 , [ [ 'field' => 'disallow' , 'value' => "/a/\nUser-agent: *" ] ] ) ;
    }
}
