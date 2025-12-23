<?php

namespace RcmStudio\Mercury\Tests;

use Orchestra\Testbench\TestCase;
use RcmStudio\Mercury\MercuryServiceProvider;

class ExampleTest extends TestCase
{
    protected function getPackageProviders($app)
    {
        return [MercuryServiceProvider::class];
    }

    /** @test */
    public function true_is_true()
    {
        $this->assertTrue(true);
    }
}