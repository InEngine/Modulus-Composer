---
name: inengine-modulus-composer
description: "Use when installing, updating, approving or removing InEngine modules with the modulus-composer commands, when calling ComposerModuleClient from code, or when testing code that would run Composer."
---

# Modules through Composer

## Install and turn on

```bash
php artisan modulus-composer:require inengine/alert
php artisan modulus:enable inengine/alert
```

Without a constraint the installed version is written to `composer.json` as `~x.y.z`. For a branch or a path repository give the constraint, since `~dev-main` is not valid:

```bash
php artisan modulus-composer:require inengine/alert "*@dev"
```

## Update

```bash
php artisan modulus:outdated
php artisan modulus-composer:update inengine/alert
php artisan modulus-composer:approve inengine/alert 1.4.0
```

`update` stays inside the constraint. `approve` changes the constraint first; use it for minor and major versions after reading the changelog. Leave out the package only when all packages of the host may change.

Commit `composer.json` and `composer.lock` afterwards. On a live server deploy the lock file instead of running these commands there.

## Remove

```bash
php artisan modulus-composer:remove inengine/alert
```

Modulus refuses while another enabled module needs it. The tables stay in the database.

## From code

```php
use InEngine\ModulusComposer\Composer\ComposerModuleClient;
use InEngine\ModulusComposer\Exceptions\ComposerProcessFailedException;

try {
    app(ComposerModuleClient::class)->require('inengine/alert', '^1.0');
} catch (ComposerProcessFailedException $e) {
    report($e);   // $e->stderr has the message of Composer
}
```

Run it in a console command or a queued job with a long timeout. When Composer fails, nothing is published or enabled, but `approve()` has already changed the constraint. Restore `composer.json` then.

## Tests

Never run Composer in a test. Replace the runner before the client is resolved:

```php
use InEngine\ModulusComposer\Contracts\ComposerProcessRunner;

$runner = new class implements ComposerProcessRunner {
    public array $calls = [];

    public function run(array $arguments): string
    {
        $this->calls[] = $arguments;

        return '';
    }
};
app()->instance(ComposerProcessRunner::class, $runner);
```

Set `modulus-composer.working_directory` to a temporary folder with its own `composer.json`, so the one of the project is not changed.
