<?php

namespace oihana\robots\helpers;

use PHPUnit\Framework\TestCase;

final class RobotsFieldTest extends TestCase
{
    public function testAFieldIsItsNameInLowerCaseAndItsTrimmedValue() :void
    {
        $this->assertSame( [ 'user-agent' , 'ExampleBot' ] , robotsField( '  User-Agent :  ExampleBot  ' ) ) ;
        $this->assertSame( [ 'disallow' , '/tmp/' ] , robotsField( 'DISALLOW: /tmp/' ) ) ;
    }

    public function testACommentIsLeftOut() :void
    {
        $this->assertSame( [ 'disallow' , '/tmp/' ] , robotsField( 'Disallow: /tmp/ # private' ) ) ;
        $this->assertNull( robotsField( '# Disallow: /tmp/' ) ) ;
    }

    public function testAnEmptyValueIsAValue() :void
    {
        $this->assertSame( [ 'disallow' , '' ] , robotsField( 'Disallow:' ) ) ;
    }

    public function testOnlyTheFirstColonSplits() :void
    {
        $this->assertSame( [ 'sitemap' , 'https://www.example.com/sitemap.xml' ] , robotsField( 'Sitemap: https://www.example.com/sitemap.xml' ) ) ;
    }

    public function testALineWithNoFieldIsNull() :void
    {
        $this->assertNull( robotsField( '' ) ) ;
        $this->assertNull( robotsField( '   ' ) ) ;
        $this->assertNull( robotsField( 'no colon here' ) ) ;
        $this->assertNull( robotsField( ': no name' ) ) ;
    }

    public function testAByteOrderMarkIsNotPartOfTheName() :void
    {
        $this->assertSame( [ 'user-agent' , '*' ] , robotsField( "\xEF\xBB\xBFUser-agent: *" ) ) ;
    }
}
