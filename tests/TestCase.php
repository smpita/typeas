<?php

namespace Smpita\TypeAs\Tests;

use Faker\Factory;
use Faker\Generator;
use PHPUnit\Framework\TestCase as FrameworkTestCase;
use Smpita\TypeAs\Tests\Testing\Concerns\HandlesFluentBuilder;

class TestCase extends FrameworkTestCase
{
    use HandlesFluentBuilder;

    protected Generator $faker;

    protected function setUp(): void
    {
        parent::setUp();
        $this->faker = Factory::create();
    }
}
