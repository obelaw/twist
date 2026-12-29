# Changelog

All notable changes to `obelaw/twist` will be documented in this file.

## v1.5.0 - 2026-12-30

### Added
- Added `Obelaw\Twist\Layers\Contracts\SetsUpWorkspace`: a layer prepares a new workspace for its industry in named steps, which the host app runs without knowing the industry.
- Layers can be registered from a provider's `register()`, so they are complete before anything reads them.

### Removed
- Removed the `twist.verticals` config. A layer's `requires()` and `optional()`, read from `LayerRegistry`, take its place.

## v1.4.0 - 2026-12-29

### Added
- Added `Obelaw\Twist\Layers`: a product for one industry describes itself in one class (`Contracts\Layer`) and registers it in `LayerRegistry`. A layer that implements `Contracts\RewordsModules` also words the screens of the modules.
- The application's translator now asks the workspace's layer first, so a module that keeps its text in language files can be reworded without any change. `Wording::get()` keeps working.

## v1.3.0 - 2026-12-28

### Added
- Added `Obelaw\Twist\Support\Wording`: a package can put lines of a module's screens in the words of an industry, for the workspaces of that industry only.
- Added the `twist.verticals` config, where a product for one industry declares the shared modules it requires and the ones it adapts when they are on.

## v1.2.0 - 2026-11-26

### Added
- Added `Obelaw\Twist\Support\TwistPanel::configure()` and `TwistPanel::tenancy()` bridging Filament v5 panels and Livewire requests with `obelaw/ium-tenancy` persistent middleware (`InitializeTenancy`).
- Added `Obelaw\Twist\Base\BaseResource` with `protected static bool $isScopedToTenant = false` for Database-per-Tenant isolation.
- Added `BaseAddon::moduleKey()`, `BaseAddon::isEnabledForCurrentTenant()`, and `BaseAddon::discoverComponents()` helpers (standardizing addons without hijacking host panel colors).
- Added `TwistManager::defaultPanel()` and `TwistManager::reset()` (fixing `AddonRegistrar::register()` when `$panels` is omitted).
- Added `AddonRegistrar::reset()` and `AddonsPool::reset()` for test/Octane isolation.
- Added Pest feature test suite verifying Filament v5 panel setup, Livewire persistent middleware isolation across two concurrent SQLite tenant databases, and per-tenant addon gating.
- Added `LICENSE`, `.gitattributes`, `phpunit.xml`, `README.md`, and PHP 8.2–8.4 / Laravel 11–13 / Filament 5 CI matrix.

### Changed
- Targeted **Filament `^5.0` ONLY** (`php ^8.2`, `laravel/framework ^11.0|^12.0|^13.0`, `obelaw/ium ^1.0`, `minimum-stability: stable`).
- Updated `BaseModel::getConnectionName()` to resolve active `TenantContext::connectionName()` dynamically and added double-prefix table guards in `BaseModel` and `BaseMigration`.

### Removed
- Removed obsolete `HasDBTenancy` trait, `TenancyManager`, `Tenancy` facade, `DriverFactory`, `MultiTenantDriver`, `IsolationDriver`, `TenantDTO`, `MigrateTenancyService`, `TenancyMigrateCommand`, and `config/tenancy.php` in favor of `obelaw/ium-tenancy` `^1.0`.
