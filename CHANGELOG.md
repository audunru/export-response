# [6.0.0](https://github.com/audunru/export-response/compare/v5.3.0...v6.0.0) (2026-12-22)

* feat!: require PHP 8.4 ([#145](https://github.com/audunru/export-response/issues/145)) ([6dc216c](https://github.com/audunru/export-response/commit/6dc216c6686a95933a001c730cad9094477dd781))

### BREAKING CHANGES

* PHP 8.4 is now the minimum required version.

# [5.3.0](https://github.com/audunru/export-response/compare/v5.2.0...v5.3.0) (2026-12-22)

### Features

* add columns option and keep typed values in exports ([#144](https://github.com/audunru/export-response/issues/144)) ([9e6e191](https://github.com/audunru/export-response/commit/9e6e191775677ae944718f3d3ae2d1b940093053))

# [5.2.0](https://github.com/audunru/export-response/compare/v5.1.3...v5.2.0) (2026-10-30)


### Features

* add opt-in escaping of formula characters in csv export ([#131](https://github.com/audunru/export-response/issues/131)) ([839eefc](https://github.com/audunru/export-response/commit/839eefcc3431dab7cae3542552f91e49de5fb625)), closes [#129](https://github.com/audunru/export-response/issues/129)

## [5.1.3](https://github.com/audunru/export-response/compare/v5.1.2...v5.1.3) (2026-10-11)


### Bug Fixes

* add Vary: Accept to responses from export middleware ([#126](https://github.com/audunru/export-response/issues/126)) ([7d345fd](https://github.com/audunru/export-response/commit/7d345fda9e926db4f8a68c3490ef9890e9693eb7))

## [5.1.2](https://github.com/audunru/export-response/compare/v5.1.1...v5.1.2) (2026-10-11)


### Bug Fixes

* write xlsx strings as text cells to prevent formula injection ([#125](https://github.com/audunru/export-response/issues/125)) ([287e021](https://github.com/audunru/export-response/commit/287e021b2d665dacf844b80cbc5fe4e09eeb7ed7))

## [5.1.1](https://github.com/audunru/export-response/compare/v5.1.0...v5.1.1) (2026-06-03)


### Bug Fixes

* build Content-Disposition with HeaderUtils to prevent header injection ([#107](https://github.com/audunru/export-response/issues/107)) ([50175f9](https://github.com/audunru/export-response/commit/50175f906e5dc8db05dae7cd711a5c64dd3f791f))

# [5.1.0](https://github.com/audunru/export-response/compare/v5.0.1...v5.1.0) (2026-05-25)


### Features

* add Trivy security scan workflow ([#102](https://github.com/audunru/export-response/issues/102)) ([620f777](https://github.com/audunru/export-response/commit/620f7771c0cdf69ccc5dd28eb088ee5c3c099cfa))

## [5.0.1](https://github.com/audunru/export-response/compare/v5.0.0...v5.0.1) (2026-04-14)


### Bug Fixes

* use L13 compatible has-parameters ([#98](https://github.com/audunru/export-response/issues/98)) ([ff38ab5](https://github.com/audunru/export-response/commit/ff38ab5d7d71508888c1a45a5085f75cc919dda2))

# [5.0.0](https://github.com/audunru/export-response/compare/v4.0.1...v5.0.0) (2026-03-24)


### Code Refactoring

* replace enum package with native enum ([44ef79a](https://github.com/audunru/export-response/commit/44ef79a7b1b6493952561b9428ca1d6e1b77afdc))


### BREAKING CHANGES

* Change MimeType::Csv() to MimeType::Csv (same for all enum values)

## [4.0.1](https://github.com/audunru/export-response/compare/v4.0.0...v4.0.1) (2026-03-24)


### Bug Fixes

* laravel 13 support including dependencies ([#95](https://github.com/audunru/export-response/issues/95)) ([74666e4](https://github.com/audunru/export-response/commit/74666e484f31a49464fa761c922a5935d6c33c96))

# [4.0.0](https://github.com/audunru/export-response/compare/v3.0.4...v4.0.0) (2026-03-24)


### Features

* laravel 13 support ([#93](https://github.com/audunru/export-response/issues/93)) ([9121ed2](https://github.com/audunru/export-response/commit/9121ed2f778212828e19232e94cb994a3b297690))


### BREAKING CHANGES

* Laravel 13 is now the minimum required version, which also means PHP 8.3 is required

## [3.0.4](https://github.com/audunru/export-response/compare/v3.0.3...v3.0.4) (2025-11-15)


### Bug Fixes

* force semantic release ([9e75267](https://github.com/audunru/export-response/commit/9e7526768d130c3ed9a21b8330af64e42dd6b981))

# Changelog

## [3.0.2](https://github.com/audunru/export-response/compare/v3.0.1...v3.0.2) (2025-10-02)


### Miscellaneous Chores

* **deps-dev:** bump friendsofphp/php-cs-fixer ([#65](https://github.com/audunru/export-response/issues/65)) ([bf76e1b](https://github.com/audunru/export-response/commit/bf76e1b20965f2b1daf5b4de01e5a0a5bb52e7d4))
* **deps:** bump laravel/framework in the production-dependencies group ([#64](https://github.com/audunru/export-response/issues/64)) ([2ccd173](https://github.com/audunru/export-response/commit/2ccd173b6e4b54713ba9fc35504c9b329fc38187))

## [3.0.1](https://github.com/audunru/export-response/compare/v3.0.0...v3.0.1) (2025-09-16)


### Miscellaneous Chores

* **deps-dev:** bump friendsofphp/php-cs-fixer ([#54](https://github.com/audunru/export-response/issues/54)) ([4ee8088](https://github.com/audunru/export-response/commit/4ee8088f547e82ed7824269661115c353f8508ab))
* **deps-dev:** bump friendsofphp/php-cs-fixer ([#57](https://github.com/audunru/export-response/issues/57)) ([d5749a8](https://github.com/audunru/export-response/commit/d5749a8d64913bbcd46371034d178574c04ca5be))
* **deps-dev:** bump friendsofphp/php-cs-fixer ([#63](https://github.com/audunru/export-response/issues/63)) ([e48511c](https://github.com/audunru/export-response/commit/e48511c8899bed859a89d3729ee2b99a8b2cf77a))
* **deps-dev:** bump the development-dependencies group with 3 updates ([#58](https://github.com/audunru/export-response/issues/58)) ([f3808b5](https://github.com/audunru/export-response/commit/f3808b5352ac29cf2cdebcb45946d2f93abbef48))
* **deps:** bump actions/checkout from 4 to 5 ([#61](https://github.com/audunru/export-response/issues/61)) ([8c802f6](https://github.com/audunru/export-response/commit/8c802f6033d6db788c450759cbed47eecf9d584c))
* **deps:** bump amannn/action-semantic-pull-request from 5 to 6 ([#60](https://github.com/audunru/export-response/issues/60)) ([f8f2d4c](https://github.com/audunru/export-response/commit/f8f2d4c348d47bb5232b10523f03dd753cc9de40))
* **deps:** bump laravel/framework in the production-dependencies group ([#53](https://github.com/audunru/export-response/issues/53)) ([65967b3](https://github.com/audunru/export-response/commit/65967b3de2c041d163399d4a8ddb800efe3aa8a8))
* **deps:** bump laravel/framework in the production-dependencies group ([#59](https://github.com/audunru/export-response/issues/59)) ([7806da8](https://github.com/audunru/export-response/commit/7806da8ecf6310ab20693eec3101fe3e57370fb9))
* **deps:** bump laravel/framework in the production-dependencies group ([#62](https://github.com/audunru/export-response/issues/62)) ([e80caca](https://github.com/audunru/export-response/commit/e80caca721232fa6c9da423aeb388e1ca98d3948))
* **deps:** bump the production-dependencies group with 2 updates ([#56](https://github.com/audunru/export-response/issues/56)) ([dc7399b](https://github.com/audunru/export-response/commit/dc7399b283cda61d6673d105b6b5f6cf7b29d2fa))

## [3.0.0](https://github.com/audunru/export-response/compare/v2.0.8...v3.0.0) (2025-06-10)


### ⚠ BREAKING CHANGES

* laravel 12 support ([#45](https://github.com/audunru/export-response/issues/45))

### Features

* laravel 12 support ([#45](https://github.com/audunru/export-response/issues/45)) ([cbc7ab1](https://github.com/audunru/export-response/commit/cbc7ab1d0f1cb7c3af1b1e2ab3a4ec71b32ad42d))


### Miscellaneous Chores

* **deps-dev:** bump friendsofphp/php-cs-fixer ([#47](https://github.com/audunru/export-response/issues/47)) ([145474c](https://github.com/audunru/export-response/commit/145474c9bd2030414215a82dcc939d7397d46c6e))
* **deps-dev:** bump php-coveralls/php-coveralls ([#52](https://github.com/audunru/export-response/issues/52)) ([51642d6](https://github.com/audunru/export-response/commit/51642d6d34d95e98bc2d7f3e88f8fead5578cf7c))
* **deps:** bump league/commonmark in the composer group ([#50](https://github.com/audunru/export-response/issues/50)) ([9249a0c](https://github.com/audunru/export-response/commit/9249a0c70c9201ee12f66589917789a0cf74fcac))
* **deps:** bump spatie/laravel-package-tools ([#46](https://github.com/audunru/export-response/issues/46)) ([9fbcf0a](https://github.com/audunru/export-response/commit/9fbcf0a891716ed92fe89d6230ef35f364e51831))
* **deps:** bump spatie/laravel-package-tools ([#49](https://github.com/audunru/export-response/issues/49)) ([6a322b9](https://github.com/audunru/export-response/commit/6a322b95afdfd36450ea3bc4d372768cff75b0dd))
* **deps:** bump timacdonald/has-parameters ([#51](https://github.com/audunru/export-response/issues/51)) ([580989b](https://github.com/audunru/export-response/commit/580989b78f35c8f969266c49d2e582a18a699eaa))

## [2.0.8](https://github.com/audunru/export-response/compare/v2.0.7...v2.0.8) (2025-03-16)


### Miscellaneous Chores

* **deps-dev:** bump friendsofphp/php-cs-fixer ([#41](https://github.com/audunru/export-response/issues/41)) ([abba5a7](https://github.com/audunru/export-response/commit/abba5a7d7e3adbc4341810c41b6c2d4b5130d080))
* **deps-dev:** bump friendsofphp/php-cs-fixer ([#43](https://github.com/audunru/export-response/issues/43)) ([7b83a30](https://github.com/audunru/export-response/commit/7b83a30a7c3f32240b5fb24585fdc1e13529b55c))
* rename master branch to main ([ab648c3](https://github.com/audunru/export-response/commit/ab648c38a1212c4fb579870f66f17e3b38185c1b))

## [2.0.7](https://github.com/audunru/export-response/compare/v2.0.6...v2.0.7) (2025-03-07)


### Miscellaneous Chores

* **deps-dev:** bump friendsofphp/php-cs-fixer ([#38](https://github.com/audunru/export-response/issues/38)) ([718caba](https://github.com/audunru/export-response/commit/718caba40e32f9759a3db1465dbefc12ee27def7))
* **deps-dev:** bump friendsofphp/php-cs-fixer ([#39](https://github.com/audunru/export-response/issues/39)) ([a03a081](https://github.com/audunru/export-response/commit/a03a0814b8bd7ea42161d301ff2a505374e908be))
* **deps-dev:** bump friendsofphp/php-cs-fixer from 3.68.5 to 3.69.0 ([#34](https://github.com/audunru/export-response/issues/34)) ([c48fbea](https://github.com/audunru/export-response/commit/c48fbea7a1f8b1577f8af506d66090ba0c04b489))
* **deps-dev:** bump orchestra/testbench from 9.9.0 to 9.10.0 ([#36](https://github.com/audunru/export-response/issues/36)) ([7b36575](https://github.com/audunru/export-response/commit/7b365750e3b7ab3a673dd45f4abf8534980f5457))
* **deps-dev:** bump spatie/simple-excel from 3.7.1 to 3.7.2 ([#35](https://github.com/audunru/export-response/issues/35)) ([0b15164](https://github.com/audunru/export-response/commit/0b15164d0b9e80a1af91f373cc7270e0cf221799))
* **deps:** bump laravel/framework in the composer group ([#40](https://github.com/audunru/export-response/issues/40)) ([1de5e7c](https://github.com/audunru/export-response/commit/1de5e7c992ed9d2eeed7a49412a94d7ba6b50279))

## [2.0.6](https://github.com/audunru/export-response/compare/v2.0.5...v2.0.6) (2025-02-14)


### Miscellaneous Chores

* **deps:** bump spatie/laravel-package-tools from 1.18.3 to 1.19.0 ([#32](https://github.com/audunru/export-response/issues/32)) ([5d1ead0](https://github.com/audunru/export-response/commit/5d1ead08cc3eb78e5e5d93989c2da2402b1c18d5))

## [2.0.5](https://github.com/audunru/export-response/compare/v2.0.4...v2.0.5) (2025-02-01)


### Miscellaneous Chores

* dependabot config ([e277824](https://github.com/audunru/export-response/commit/e277824a5f64c3be0b091843c5e39290bc2b14f2))
* **deps-dev:** bump orchestra/testbench from 9.2.0 to 9.9.0 ([#30](https://github.com/audunru/export-response/issues/30)) ([ce027ab](https://github.com/audunru/export-response/commit/ce027abd06c4d375002db8e394826aa7bbc0535b))
* **deps-dev:** bump spatie/array-to-xml from 3.3.0 to 3.4.0 ([#31](https://github.com/audunru/export-response/issues/31)) ([d1debe0](https://github.com/audunru/export-response/commit/d1debe0079cab71e2872b501f3746de6137eb5c9))
* **deps-dev:** bump spatie/simple-excel from 3.6.0 to 3.7.1 ([#28](https://github.com/audunru/export-response/issues/28)) ([ef18c52](https://github.com/audunru/export-response/commit/ef18c521c101af7221cf01df28432caf2e001f5e))

## [2.0.4](https://github.com/audunru/export-response/compare/v2.0.3...v2.0.4) (2024-12-10)


### Miscellaneous Chores

* **deps:** bump laravel/framework ([#23](https://github.com/audunru/export-response/issues/23)) ([4d35386](https://github.com/audunru/export-response/commit/4d35386e0947f5f602c21decbb090b7c171e4aa7))
* **deps:** bump league/commonmark ([#25](https://github.com/audunru/export-response/issues/25)) ([541ed76](https://github.com/audunru/export-response/commit/541ed76052053bc0bb2d8df73a927c3cef5ee7a8))

## [2.0.3](https://github.com/audunru/export-response/compare/v2.0.2...v2.0.3) (2024-11-06)


### Miscellaneous Chores

* **deps:** bump the composer group across 1 directory with 2 updates ([#21](https://github.com/audunru/export-response/issues/21)) ([0112368](https://github.com/audunru/export-response/commit/0112368c485b1c458621a8d617d13f299786a242))

## [2.0.2](https://github.com/audunru/export-response/compare/v2.0.1...v2.0.2) (2024-08-25)


### Miscellaneous Chores

* update dependencies ([d4d9702](https://github.com/audunru/export-response/commit/d4d97020ac6ed7793df02c199ad40d98b82841e1))

## [2.0.1](https://github.com/audunru/export-response/compare/v2.0.0...v2.0.1) (2024-05-20)


### Miscellaneous Chores

* parallel php-cs-fixer ([ae79b13](https://github.com/audunru/export-response/commit/ae79b1342f67c3708ab4bc7823dce16bb22778ea))

## [2.0.0](https://github.com/audunru/export-response/compare/v1.0.1...v2.0.0) (2024-05-17)


### ⚠ BREAKING CHANGES

* laravel 11 support ([#15](https://github.com/audunru/export-response/issues/15))

### Features

* laravel 11 support ([#15](https://github.com/audunru/export-response/issues/15)) ([8e8c8fb](https://github.com/audunru/export-response/commit/8e8c8fb298ef49439350a97d35fe928a5c94c2a8))


### Performance Improvements

* service provider is deferrable ([91a7624](https://github.com/audunru/export-response/commit/91a76243a1f48a752a3fe11f88728a9e504d6f5e))


### Miscellaneous Chores

* use released version of has-parameters ([#17](https://github.com/audunru/export-response/issues/17)) ([a2857b7](https://github.com/audunru/export-response/commit/a2857b7d4533b33f8464539d27a0b6f17207e260))

## [1.0.1](https://github.com/audunru/export-response/compare/v1.0.0...v1.0.1) (2024-04-07)


### Miscellaneous Chores

* delete prettier config ([3c599a1](https://github.com/audunru/export-response/commit/3c599a1b3c4ca41a7e1a9b095e409bbe640f4e2d))
* update dependencies ([b8efa0e](https://github.com/audunru/export-response/commit/b8efa0e7c84556a1df49f65f081040602b9822b3))
* update phpunit ([36a2cad](https://github.com/audunru/export-response/commit/36a2cad07d4ac056dc28212d71b3622251a90a44))
* update styleci config ([643f030](https://github.com/audunru/export-response/commit/643f030b976bbe721dff512eb33f4b95a7d7c98a))
