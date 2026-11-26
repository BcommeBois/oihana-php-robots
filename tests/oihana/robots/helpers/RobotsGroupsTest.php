<?php

namespace oihana\robots\helpers;

use PHPUnit\Framework\TestCase;

final class RobotsGroupsTest extends TestCase
{
    public function testTheGroupsOfAFile() :void
    {
        $this->assertSame
        (
            [
                [
                    'agents'     => [ '*' ] ,
                    'agentLines' => [ 2 ] ,
                    'rules'      =>
                    [
                        [ 'field' => 'disallow' , 'value' => '/wp-admin/'                 , 'line' => 3 ] ,
                        [ 'field' => 'allow'    , 'value' => '/wp-admin/admin-ajax.php'   , 'line' => 4 ] ,
                    ] ,
                    'crawlDelay' => null ,
                    'lines'      => [ 2 , 3 , 4 ] ,
                ] ,
                [
                    'agents'     => [ 'ExampleBot' ] ,
                    'agentLines' => [ 8 ] ,
                    'rules'      => [ [ 'field' => 'disallow' , 'value' => '/tmp/' , 'line' => 10 ] ] ,
                    'crawlDelay' => [ 'value' => '10' , 'line' => 9 ] ,
                    'lines'      => [ 8 , 9 , 10 ] ,
                ] ,
                [
                    'agents'     => [ '*' ] ,
                    'agentLines' => [ 13 ] ,
                    'rules'      => [ [ 'field' => 'disallow' , 'value' => '/wp-content/uploads/exports/' , 'line' => 14 ] ] ,
                    'crawlDelay' => null ,
                    'lines'      => [ 13 , 14 ] ,
                ] ,
                [
                    'agents'     => [ 'ABot' , 'BBot' ] ,
                    'agentLines' => [ 16 , 17 ] ,
                    'rules'      => [ [ 'field' => 'disallow' , 'value' => '/' , 'line' => 18 ] ] ,
                    'crawlDelay' => null ,
                    'lines'      => [ 16 , 17 , 18 ] ,
                ] ,
            ] ,
            robotsGroups( (string) file_get_contents( __DIR__ . '/../../../fixtures/robots.txt' ) )
        ) ;
    }

    public function testNoGroupWithoutAUserAgent() :void
    {
        $this->assertSame( [] , robotsGroups( '' ) ) ;
        $this->assertSame( [] , robotsGroups( "# nothing\nSitemap: https://www.example.com/s.xml\n" ) ) ;
    }

    public function testARuleBeforeTheFirstUserAgentBelongsToNoGroup() :void
    {
        $groups = robotsGroups( "Disallow: /early/\nUser-agent: *\nDisallow: /tmp/\n" ) ;

        $this->assertCount( 1 , $groups ) ;
        $this->assertSame( [ [ 'field' => 'disallow' , 'value' => '/tmp/' , 'line' => 3 ] ] , $groups[ 0 ][ 'rules' ] ) ;
    }

    public function testAGroupWithoutRule() :void
    {
        $groups = robotsGroups( "User-agent: ExampleBot\n" ) ;

        $this->assertSame( [ 'ExampleBot' ] , $groups[ 0 ][ 'agents' ] ) ;
        $this->assertSame( [] , $groups[ 0 ][ 'rules' ] ) ;
        $this->assertSame( [ 1 ] , $groups[ 0 ][ 'lines' ] ) ;
    }

    public function testCommentsBlankLinesAndOtherFieldsDoNotSplitTheUserAgents() :void
    {
        $groups = robotsGroups( "User-agent: ABot\n# and\n\nSitemap: https://www.example.com/s.xml\nUser-agent: BBot\nDisallow: /\n" ) ;

        $this->assertCount( 1 , $groups ) ;
        $this->assertSame( [ 'ABot' , 'BBot' ] , $groups[ 0 ][ 'agents' ] ) ;
        $this->assertSame( [ 1 , 5 , 6 ] , $groups[ 0 ][ 'lines' ] ) ;
    }

    public function testAUserAgentAfterACrawlDelayOpensAGroup() :void
    {
        $this->assertCount( 2 , robotsGroups( "User-agent: ABot\nCrawl-delay: 5\nUser-agent: BBot\nDisallow: /\n" ) ) ;
    }

    public function testTheFirstCrawlDelayIsTheGroupsAndEveryOneIsItsLine() :void
    {
        $groups = robotsGroups( "User-agent: ABot\nCrawl-delay: 10\nDisallow: /\nCrawl-delay: 5\n" ) ;

        $this->assertSame( [ 'value' => '10' , 'line' => 2 ] , $groups[ 0 ][ 'crawlDelay' ] ) ;
        $this->assertSame( [ 1 , 2 , 3 , 4 ] , $groups[ 0 ][ 'lines' ] ) ;
    }

    public function testCaseCommentsAndLineEndingsDoNotChangeTheReading() :void
    {
        $groups = robotsGroups( "\xEF\xBB\xBFuser-AGENT: ExampleBot # the robot\r\nDISALLOW: /tmp/ # private\r\n" ) ;

        $this->assertSame( [ 'ExampleBot' ] , $groups[ 0 ][ 'agents' ] ) ;
        $this->assertSame( [ [ 'field' => 'disallow' , 'value' => '/tmp/' , 'line' => 2 ] ] , $groups[ 0 ][ 'rules' ] ) ;
    }

    public function testAnEmptyDisallowIsARule() :void
    {
        $this->assertSame( [ [ 'field' => 'disallow' , 'value' => '' , 'line' => 2 ] ] , robotsGroups( "User-agent: *\nDisallow:\n" )[ 0 ][ 'rules' ] ) ;
    }
}
