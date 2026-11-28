<?php

namespace oihana\robots\helpers;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

/**
 * What to write for one robot, on a file with two `*` groups, the second a plugin's, and a
 * robot's group with its Crawl-delay.
 */
final class RobotsChangePlanTest extends TestCase
{
    private const string TEXT =
        "User-agent: *\n"
      . "Disallow: /wp-admin/\n"
      . "Allow: /wp-admin/admin-ajax.php\n"
      . "\n"
      . "User-agent: ExampleBot\n"
      . "Crawl-delay: 10\n"
      . "Disallow: /wp-admin/\n"
      . "Allow: /wp-admin/admin-ajax.php\n"
      . "\n"
      . "#Export Plugin Rule\n"
      . "User-agent: *\n"
      . "Disallow: /wp-content/uploads/exports/\n" ;

    private const array WP_JSON = [ 'field' => 'disallow' , 'value' => '/wp-json/' ] ;

    public function testARuleAddedToTheRobotsGroupWithTheStarRuleItLacked() :void
    {
        $plan = robotsChangePlan( self::TEXT , 'ExampleBot' , [ self::WP_JSON ] ) ;

        $this->assertSame
        (
            str_replace
            (
                "Allow: /wp-admin/admin-ajax.php\n\n#Export" ,
                "Allow: /wp-admin/admin-ajax.php\nDisallow: /wp-content/uploads/exports/\nDisallow: /wp-json/\n\n#Export" ,
                self::TEXT
            ) ,
            $plan[ 'text' ]
        ) ;

        $this->assertFalse( $plan[ 'created' ] ) ;
        $this->assertSame( 1 , $plan[ 'ownGroups' ] ) ;
        $this->assertSame( [ [ 'field' => 'disallow' , 'value' => '/wp-content/uploads/exports/' ] ] , $plan[ 'copied' ] ) ;
        $this->assertSame( [ self::WP_JSON ] , $plan[ 'added' ] ) ;
        $this->assertSame( [ 'from' => '10' , 'to' => '10' ] , $plan[ 'crawlDelay' ] ) ;
    }

    public function testANewGroupCarriesTheRulesOfEveryStarGroupFirst() :void
    {
        $plan = robotsChangePlan( self::TEXT , 'OtherBot' , [ self::WP_JSON ] , '10' ) ;

        $this->assertSame
        (
            self::TEXT . "\nUser-agent: OtherBot\nCrawl-delay: 10\nDisallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\nDisallow: /wp-content/uploads/exports/\nDisallow: /wp-json/\n" ,
            $plan[ 'text' ]
        ) ;

        $this->assertTrue( $plan[ 'created' ] ) ;
        $this->assertCount( 3 , $plan[ 'copied' ] ) ;
        $this->assertSame( [ 'from' => null , 'to' => '10' ] , $plan[ 'crawlDelay' ] ) ;
    }

    public function testARuleAlreadyThereIsNotWrittenAgain() :void
    {
        $plan = robotsChangePlan( self::TEXT , 'examplebot' , [ [ 'field' => 'Disallow' , 'value' => '/wp-admin/' ] ] ) ;

        $this->assertSame( [ [ 'field' => 'disallow' , 'value' => '/wp-admin/' ] ] , $plan[ 'already' ] ) ;
        $this->assertSame( [] , $plan[ 'added' ] ) ;
        $this->assertStringContainsString( "Disallow: /wp-content/uploads/exports/\n\n#Export" , $plan[ 'text' ] , 'The star rule it lacked is still copied.' ) ;
    }

    public function testAStarRuleAskedForIsCopiedOnce() :void
    {
        $plan = robotsChangePlan( self::TEXT , 'OtherBot' , [ [ 'field' => 'disallow' , 'value' => '/wp-admin/' ] ] ) ;

        $this->assertSame( 1 , substr_count( $plan[ 'text' ] , "User-agent: OtherBot\nDisallow: /wp-admin/\n" ) ) ;
        $this->assertSame( [ [ 'field' => 'disallow' , 'value' => '/wp-admin/' ] ] , $plan[ 'already' ] ) ;
    }

    public function testTheCrawlDelayChangedAlone() :void
    {
        $plan = robotsChangePlan( self::TEXT , 'ExampleBot' , [] , '30' ) ;

        $this->assertStringContainsString( "User-agent: ExampleBot\nCrawl-delay: 30\n" , $plan[ 'text' ] ) ;
        $this->assertSame( [ 'from' => '10' , 'to' => '30' ] , $plan[ 'crawlDelay' ] ) ;
    }

    public function testNothingToChange() :void
    {
        $text = "User-agent: *\nDisallow: /a/\n\nUser-agent: ExampleBot\nDisallow: /a/\nDisallow: /wp-json/\n" ;

        $this->assertSame( $text , robotsChangePlan( $text , 'ExampleBot' , [ self::WP_JSON ] )[ 'text' ] ) ;
    }

    public function testTheFirstGroupItHoldsAlone() :void
    {
        $text = "User-agent: ABot\nUser-agent: ExampleBot\nDisallow: /a/\n\nUser-agent: ExampleBot\nDisallow: /b/\n" ;
        $plan = robotsChangePlan( $text , 'ExampleBot' , [ self::WP_JSON ] ) ;

        $this->assertSame( "User-agent: ABot\nUser-agent: ExampleBot\nDisallow: /a/\n\nUser-agent: ExampleBot\nDisallow: /b/\nDisallow: /wp-json/\n" , $plan[ 'text' ] ) ;
        $this->assertSame( 2 , $plan[ 'ownGroups' ] ) ;
    }

    public function testAGroupSharedWithOtherRobotsIsRefused() :void
    {
        try
        {
            robotsChangePlan( "User-agent: ABot\nUser-agent: ExampleBot\nDisallow: /\n" , 'ExampleBot' , [ self::WP_JSON ] ) ;
        }
        catch( InvalidArgumentException $exception )
        {
            $this->assertStringContainsString( 'ABot' , $exception->getMessage() ) ;

            return ;
        }

        $this->fail( 'A shared group was written.' ) ;
    }

    public function testTheStarIsRefused() :void
    {
        $this->expectException( InvalidArgumentException::class ) ;

        robotsChangePlan( self::TEXT , ' * ' , [ self::WP_JSON ] ) ;
    }

    public function testNoRobotIsRefused() :void
    {
        $this->expectException( InvalidArgumentException::class ) ;

        robotsChangePlan( self::TEXT , '' , [ self::WP_JSON ] ) ;
    }
}
