<?php

namespace Conduit\Tests;

use Conduit\ConduitServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
    }

    protected function getPackageProviders($app): array
    {
        return [ConduitServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $config = $app['config'];
        $config->set('database.default', 'testing');
        $config->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
        $config->set('conduit.client_id', 'cid');
        $config->set('conduit.client_secret', 'secret');
        $config->set('conduit.redirect', 'https://app.test/conduit/callback');
        $config->set('conduit.callback.enabled', true);
    }
}
