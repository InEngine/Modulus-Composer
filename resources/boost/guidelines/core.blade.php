## inengine/modulus-composer

Runs Composer for Modulus: adds, removes and updates module packages, writes the version constraints in the host's `composer.json`, and publishes config and assets afterwards. `inengine/modulus` itself never calls Composer.

It is an extension and no feature module: it is on as soon as it is installed, and is not enabled or disabled.

### Commands

- `modulus-composer:require {package} {constraint?} {--enable}`: installs, finds and publishes the module. It stays turned off unless `--enable` is given.
- `modulus-composer:remove {package}`: forgets the module in Modulus, then removes it with Composer. Tables and data stay.
- `modulus-composer:update {package?} {--with-dependencies}`: updates, then runs the upgrade steps of Modulus and publishes again.
- `modulus-composer:approve {package} {version}`: writes a new constraint for a minor or major version, then updates.

### In code

- `InEngine\ModulusComposer\Composer\ComposerModuleClient` (singleton): `require()`, `remove()`, `update()`, `approve()`, `updatePackages()`.
- It binds `ModuleUpdateApplier` of Modulus. This is what makes `modulus:update --auto` work, together with `modulus.updates.auto_patch`.
- `ComposerProcessRunner` is the interface that runs the program. Replace it in tests.
- Errors: `ComposerProcessFailedException` (with `command`, `exitCode`, `stdout`, `stderr`) and `InvalidComposerJsonException`.

### Config (`config/modulus-composer.php`)

`composer_binary`, `working_directory` (empty means `base_path()`), `timeout` in seconds, `non_interactive` flags. The constraint style comes from `modulus.upgrades.default_constraint`; the default `patch` writes `~x.y.z`.

### Rules

- `modulus-composer:update` without a package runs a plain `composer update` and so updates **every** package of the host.
- `updatePackages()` skips a package whose update fails and says nothing. Compare its result with what you asked for.
- Never call it in a web request or pass it unchecked input: it changes `composer.json` and `vendor/`, and can take minutes. The PHP user needs write access to both.
- It stores no passwords for private repositories. Set up `repositories` and `auth.json` in Composer.
- Pages for operators belong in `inengine/modulus-ui`.
