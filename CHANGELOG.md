# Changelog

All notable changes to `php-structure-discoverer` will be documented in this file.

### 2.0.0 - 2023-08-??

- Added support for using Reflection instead of PHP token parsing to discover structures

## 2.5.0 - 2026-12-18

Chains now follow parents outside the discovered directories, and the token parser handles group imports and qualified attribute names.

### Resolve chains through Composer for structures outside the scanned directories (#52)

Searching for classes with `extending()` or `implementing()` missed classes whose parent lived outside the discovered directories. A `User` model extending a package model like `CasUser`, which itself extends `Model`, was not found when you searched for classes extending `Model` (#45). The chain stopped at the first class the package had not scanned.

The package now asks Composer for the file of each unresolved parent class or interface and parses it, without loading the class. Those structures are only used to build chains and are never returned. Chains still stop at PHP built-in classes and at classes Composer cannot autoload.

```php
use Illuminate\Database\Eloquent\Model;

// Now also finds App\Models\User extends CasUser extends Model
Discover::in(app_path('Models'))->extending(Model::class)->get();
```
The lookup is on by default, so existing `extending()` and `implementing()` calls can return more results than before. Uncached runs also read some extra vendor files. You can turn the lookup off with `withoutComposerChains()`.

Thanks @rubenvanassche.

### Support group use statements (#48)

Group imports like `use Modules\Shared\Data\{LocationData, RegistrationNumberAssignmentData};` registered a single usage named `Data` and nothing for the classes in the braces. Packages that resolve docblock types through `UseDefinitionsResolver`, like typescript-transformer and laravel-data, then turned `@var RegistrationNumberAssignmentData[]` into `unknown[]` without a warning. Each member of a group now becomes its own usage, aliases included.

The same code had three related bugs, which are fixed too. `use function` and `use const` no longer register a usage named `function` or `const`. `UseDefinitionsResolver` no longer stops reading imports at the `function` keyword of a `use function` line. The second import in `use A\B, \C\D;` is no longer dropped.

Thanks @mikerockett.

### Discover attributes written with qualified names (#49)

`withAttribute()` missed classes whose attribute was written with a qualified name, such as `#[\App\Attributes\Searchable]`, `#[Attributes\Searchable]` or Doctrine's `#[ORM\Entity]`. The token parser only recorded simple names, and it also stopped at the first `]`, so an attribute after one with an array argument (`#[Indexed(['title']), Searchable]`) was lost. All name forms are now recorded, and only the `]` that closes the attribute group ends parsing.

Qualified names in `extends`, `implements` and attributes were also always prefixed with the current namespace. The first segment is now resolved through the file's `use` imports, the way PHP does it. So `use Doctrine\ORM\Mapping as ORM;` with `#[ORM\Entity]` now resolves to `Doctrine\ORM\Mapping\Entity`.

Thanks @codemaster844.

### What's Changed

* Test PHP 8.6 with Pest 5 by @freekmurze in https://github.com/spatie/php-structure-discoverer/pull/47
* Support group use statements by @mikerockett in https://github.com/spatie/php-structure-discoverer/pull/48
* Discover attributes written with qualified names by @codemaster844 in https://github.com/spatie/php-structure-discoverer/pull/49
* Test all supported PHP and Laravel versions by @rubenvanassche in https://github.com/spatie/php-structure-discoverer/pull/51
* Resolve chains through Composer for structures outside the scanned directories by @rubenvanassche in https://github.com/spatie/php-structure-discoverer/pull/52

**Full Changelog**: https://github.com/spatie/php-structure-discoverer/compare/2.4.4...2.5.0

## 2.4.4 - 2026-06-15

### What's Changed

* Revert #43: model discovery chain expansion by @freekmurze in https://github.com/spatie/php-structure-discoverer/pull/44

**Full Changelog**: https://github.com/spatie/php-structure-discoverer/compare/2.4.3...2.4.4

## 2.4.3 - 2026-06-15

### What's Changed

* Fix #42: discover models extending package models by @freekmurze in https://github.com/spatie/php-structure-discoverer/pull/43

**Full Changelog**: https://github.com/spatie/php-structure-discoverer/compare/2.4.2...2.4.3

## 2.4.2 - 2026-04-28

### What's Changed

* Fix modifier detection for classes with multiple modifiers by @adrian3d in https://github.com/spatie/php-structure-discoverer/pull/41

### New Contributors

* @adrian3d made their first contribution in https://github.com/spatie/php-structure-discoverer/pull/41

**Full Changelog**: https://github.com/spatie/php-structure-discoverer/compare/2.4.1...2.4.2

## 2.4.1 - 2026-04-17

### What's Changed

* Fix cache retrieval on Laravel 13 by manually serializing values by @freekmurze in https://github.com/spatie/php-structure-discoverer/pull/40

**Full Changelog**: https://github.com/spatie/php-structure-discoverer/compare/2.4.0...2.4.1

## 2.4.0 - 2026-02-21

Add Laravel 13 support

## 2.3.3 - 2025-11-24

### What's Changed

* Added Symfony 8 support to all symfony/* packages. by @thecaliskan in https://github.com/spatie/php-structure-discoverer/pull/36

**Full Changelog**: https://github.com/spatie/php-structure-discoverer/compare/2.3.2...2.3.3

## 2.3.2 - 2025-09-22

### What's Changed

* Fix missing single quote in file cache driver path by @SebKay in https://github.com/spatie/php-structure-discoverer/pull/29
* Update issue template by @AlexVanderbist in https://github.com/spatie/php-structure-discoverer/pull/30
* Move amphp dependencies to suggest by @riasvdv in https://github.com/spatie/php-structure-discoverer/pull/32

### New Contributors

* @SebKay made their first contribution in https://github.com/spatie/php-structure-discoverer/pull/29
* @AlexVanderbist made their first contribution in https://github.com/spatie/php-structure-discoverer/pull/30
* @riasvdv made their first contribution in https://github.com/spatie/php-structure-discoverer/pull/32

**Full Changelog**: https://github.com/spatie/php-structure-discoverer/compare/2.3.1...2.3.2

## 2.3.1 - 2025-02-14

### What's Changed

* Laravel 12.x Compatibility by @laravel-shift in https://github.com/spatie/php-structure-discoverer/pull/28

### New Contributors

* @laravel-shift made their first contribution in https://github.com/spatie/php-structure-discoverer/pull/28

**Full Changelog**: https://github.com/spatie/php-structure-discoverer/compare/2.3.0...2.3.1

## 2.3.0 - 2025-01-13

### What's Changed

* Fix parsing classes containing anonymous classes by @stevebauman in https://github.com/spatie/php-structure-discoverer/pull/27

**Full Changelog**: https://github.com/spatie/php-structure-discoverer/compare/2.2.1...2.3.0

## 2.2.1 - 2024-12-16

### What's Changed

* Fix typo in `README.md` by @PerryvanderMeer in https://github.com/spatie/php-structure-discoverer/pull/24
* Fix PHP 8.4 deprecation by @LordSimal in https://github.com/spatie/php-structure-discoverer/pull/26

### New Contributors

* @PerryvanderMeer made their first contribution in https://github.com/spatie/php-structure-discoverer/pull/24
* @LordSimal made their first contribution in https://github.com/spatie/php-structure-discoverer/pull/26

**Full Changelog**: https://github.com/spatie/php-structure-discoverer/compare/2.2.0...2.2.1

## 2.2.0 - 2024-08-29

- Add a new uses resolver which can be used by external packages

## 2.1.2 - 2024-08-13

- Fix issue where string or int backed enums with interfaces were not discovered
- Added extra types

## 2.1.1 - 2024-03-13

### What's Changed

* Create cache when requested (fixes #17) by @francoism90 in https://github.com/spatie/php-structure-discoverer/pull/18

**Full Changelog**: https://github.com/spatie/php-structure-discoverer/compare/2.1.0...2.1.1

## 2.1.0 - 2024-02-16

### What's Changed

* Fix doc example spacing by @stevebauman in https://github.com/spatie/php-structure-discoverer/pull/15
* Laravel 11 by @rubenvanassche in https://github.com/spatie/php-structure-discoverer/pull/16
* Dropped support for Laravel 9

**Full Changelog**: https://github.com/spatie/php-structure-discoverer/compare/2.0.1...2.1.0

## 2.0.1 - 2024-01-08

### What's Changed

* Docs - Fix config publish command by @stevebauman in https://github.com/spatie/php-structure-discoverer/pull/14
* chore: update dependencies by @jameswagoner in https://github.com/spatie/php-structure-discoverer/pull/13

### New Contributors

* @jameswagoner made their first contribution in https://github.com/spatie/php-structure-discoverer/pull/13

**Full Changelog**: https://github.com/spatie/php-structure-discoverer/compare/2.0.0...2.0.1

## 2.0.0 - 2023-12-21

- Add support for discovering structures using Reflection

## 1.2.1 - 2023-08-04

- Add better support for detecting Laravel

## 1.2.0 - 2023-07-27

### What's Changed

- Add ability to sort discovered files by @stevebauman in https://github.com/spatie/php-structure-discoverer/pull/6

### New Contributors

- @stevebauman made their first contribution in https://github.com/spatie/php-structure-discoverer/pull/6

**Full Changelog**: https://github.com/spatie/php-structure-discoverer/compare/1.1.1...1.2.0

## 1.1.1 - 2023-03-24

- Add symphony finder as a requirement

## 1.1.0 - 2023-03-17

- Allow discovered structures to be built using reflection

## 1.0.1 - 2023-02-10

- Fix require with file cache driver

## 0.0.5 - 2023-02-10

Test release

## 0.0.3 - 2022-12-16

- test release

## 0.0.2 - 2022-08-18

- experimental release

## 1.0.0 - 202X-XX-XX

- initial release
