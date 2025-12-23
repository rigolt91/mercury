<?php

namespace Rigolt91\MercuryLaravel\Tests;

use Orchestra\Testbench\TestCase;
use Rigolt91\MercuryLaravel\MercuryLaravelServiceProvider;

class ExampleTest extends TestCase
{
    protected function getPackageProviders($app)
    {
        return [MercuryLaravelServiceProvider::class];
    }

    /** @test */
    public function true_is_true()
    {
        $this->assertTrue(true);
    }
}