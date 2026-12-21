# Upgrading from Datastar 1 to 2

Datastar 2 requires Craft CMS 6 and PHP 8.5 or later. Update the plugin and any direct requirement on the standalone Datastar module to version 2.

## Configuration

Move custom settings from `config/datastar.php` to `config/craft/datastar.php`. Return a flat array of overrides in the new file. Move any settings under `'*'` or environment-specific keys to the top level and use Laravel’s `env()` helper for environment-specific values.

Publish the JavaScript bundles if your deployment does not publish plugin assets automatically.

```shell
php artisan vendor:publish --tag=datastar
```

After the upgrade, clear any page or template caches that contain generated Datastar action URLs. Existing URLs use Craft 5’s signing format. Datastar 2 generates new URLs using the Craft 6 app key.

## Twig and controllers

The `datastar` Twig variable, its request helpers, the Datastar Twig tags, and the `datastar-module` action endpoint remain available. Custom actions must be registered as Craft 6 routes and use Laravel request and response APIs. Update calls to `datastar.runAction()` if their target action paths have changed.

Inject `PutYourLightsOn\Datastar\Sse` into custom PHP controllers and return `$sse->getEventStream()`. Use the injected service to queue patches or to send them within the stream callback. For an action that changes cookies or regenerates the session, return the action’s HTTP response directly so Laravel can send the new cookies in its response headers.

For standalone control-panel use, register `PutYourLightsOn\Datastar\DatastarServiceProvider` in `bootstrap/providers.php` instead of calling `Datastar::bootstrap()`. The provider registers the aliased bundle for the control panel, so continue using `data-star-*` attributes there.

| Datastar 1 PHP API | Datastar 2 PHP API |
| --- | --- |
| `putyourlightson\datastar\Datastar::bootstrap()` | `PutYourLightsOn\Datastar\DatastarServiceProvider` |
| `putyourlightson\datastar\Datastar::getInstance()->sse` | Inject `PutYourLightsOn\Datastar\Sse` |
| `putyourlightson\datastar\traits\Sse` | Inject `PutYourLightsOn\Datastar\Sse` |
| `putyourlightson\datastar\models\Settings` | `PutYourLightsOn\Datastar\Settings` |
| `putyourlightson\datastar\helpers\Action` | `PutYourLightsOn\Datastar\Support\Action` |
| `putyourlightson\datastar\helpers\Request` | Inject `PutYourLightsOn\Datastar\Http\ActionRequest` |
