<?php
/**
 * @copyright Copyright (c) PutYourLightsOn
 */

namespace PutYourLightsOn\Datastar\Plugin;

use CraftCms\Cms\Plugin\Plugin;
use Override;
use PutYourLightsOn\Datastar\Assets;
use PutYourLightsOn\Datastar\DatastarServiceProvider;
use PutYourLightsOn\Datastar\Settings;

/** @method Settings getSettings() */
class Datastar extends Plugin
{
    protected array $publishables = [
        Assets::SOURCE => Assets::DIRECTORY,
    ];

    #[Override]
    public function register(): void
    {
        parent::register();
        $this->app->singleton(Settings::class, fn() => $this->getSettings());
    }

    public function boot(): void
    {
        $this->app->register(new DatastarServiceProvider($this->app, siteOnly: true));
    }

    #[Override]
    protected static function createSettings(): Settings
    {
        return new Settings();
    }
}
