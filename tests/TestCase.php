<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Default to Arabic locale in tests to match PWA Store Arabic-first requirement
        $this->withHeader('Accept-Language', 'ar');
    }
}
