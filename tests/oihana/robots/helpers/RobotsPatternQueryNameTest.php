<?php

namespace oihana\robots\helpers;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class RobotsPatternQueryNameTest extends TestCase
{
    /**
     * @return array<string, array{0: string, 1: string|null}>
     */
    public static function cases() :array
    {
        return
        [
            'with its ='       => [ '/*?session='  , 'session' ] ,
            'without'          => [ '/*?session'   , 'session' ] ,
            'a value after it' => [ '/*?session=1' , 'session' ] ,
            'a * after it'     => [ '/*?session*'  , 'session' ] ,
            'no ?'             => [ '/private/'    , null      ] ,
            '? at the end'     => [ '/*?'          , null      ] ,
            'after a &'        => [ '/*&session='  , null      ] ,
        ] ;
    }

    #[DataProvider('cases')]
    public function testTheName( string $value , ?string $name ) :void
    {
        $this->assertSame( $name , robotsPatternQueryName( $value ) ) ;
    }
}
