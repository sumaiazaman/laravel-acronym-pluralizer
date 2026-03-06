<?php

namespace SumaiaZaman\AcronymPluralizer\Tests;

use Illuminate\Support\Pluralizer;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class PluralizerTest extends TestCase
{
    #[Test]
    public function it_pluralizes_uppercase_acronyms_correctly()
    {
        $this->assertSame('CDs', Pluralizer::plural('CD'));
        $this->assertSame('DVDs', Pluralizer::plural('DVD'));
        $this->assertSame('URLs', Pluralizer::plural('URL'));
        $this->assertSame('APIs', Pluralizer::plural('API'));
    }

    #[Test]
    public function it_works_through_str_helper()
    {
        $this->assertSame('CDs', Str::plural('CD'));
        $this->assertSame('DVDs', Str::plural('DVD'));
        $this->assertSame('URLs', Str::plural('URL'));
        $this->assertSame('APIs', Str::plural('API'));
    }

    #[Test]
    public function it_still_uppercases_irregular_plurals()
    {
        $this->assertSame('CHILDREN', Str::plural('CHILD'));
        $this->assertSame('PEOPLE', Str::plural('PERSON'));
        $this->assertSame('MEN', Str::plural('MAN'));
    }

    #[Test]
    public function it_preserves_existing_case_behavior()
    {
        $this->assertSame('cars', Str::plural('car'));
        $this->assertSame('CARs', Str::plural('CAR'));
        $this->assertSame('Cars', Str::plural('Car'));
        $this->assertSame('children', Str::plural('child'));
        $this->assertSame('Children', Str::plural('Child'));
    }

    #[Test]
    public function it_handles_singular_count()
    {
        $this->assertSame('CD', Str::plural('CD', 1));
        $this->assertSame('DVD', Str::plural('DVD', 1));
    }

    #[Test]
    public function it_handles_lowercase_acronym_style()
    {
        $this->assertSame('cds', Str::plural('cd'));
        $this->assertSame('dvds', Str::plural('dvd'));
    }
}
