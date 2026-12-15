<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Pages are rendered with @vite; the tests should not depend on a
        // front-end build having run, so the Vite manifest is bypassed here.
        $this->withoutVite();
    }
}
