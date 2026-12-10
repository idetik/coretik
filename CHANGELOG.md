## [2.5.1](https://github.com/idetik/coretik/compare/v2.5.0...v2.5.1) (2026-12-10)


### Bug Fixes

* **email:** attachments default to an empty list ([bb4532c](https://github.com/idetik/coretik/commit/bb4532cedfc344c45a861cb5a97b8cea5903dcaf))

# [2.5.0](https://github.com/idetik/coretik/compare/v2.4.0...v2.5.0) (2026-12-10)


### Features

* **forms:** prebuilt forms scripts enqueued by Coretik ([0688f7b](https://github.com/idetik/coretik/commit/0688f7b0e5b1202e6db70d1f4af154830b2b1e67))

# [2.4.0](https://github.com/idetik/coretik/compare/v2.3.0...v2.4.0) (2026-12-09)


### Features

* **email:** mails found automatically by the emails viewer catalog ([30bc74b](https://github.com/idetik/coretik/commit/30bc74bb7ab98143ad7900950cda00fb3192d21a))

# [2.3.0](https://github.com/idetik/coretik/compare/v2.2.0...v2.3.0) (2026-11-26)


### Features

* **forms:** JSON forms and tunnel forms ([d491c0a](https://github.com/idetik/coretik/commit/d491c0ae955f09e2edfa968ae22804572c33da22))
* **forms:** scripts of the JSON and tunnel forms ([b3efa18](https://github.com/idetik/coretik/commit/b3efa18653bbaa88eebb19f6ef712f2144260fdc))

# [2.2.0](https://github.com/idetik/coretik/compare/v2.1.0...v2.2.0) (2026-11-26)


### Features

* **email:** application mailer, mail classes, queued sending and mail catalog ([49c0354](https://github.com/idetik/coretik/commit/49c0354428e6dbbee8c316cf4a07377749ba9b2e))

# [2.1.0](https://github.com/idetik/coretik/compare/v2.0.0...v2.1.0) (2026-11-26)


### Features

* **migrations:** migrations and seeders service ([36e70fb](https://github.com/idetik/coretik/commit/36e70fbbf57816310f9402c840a29db472728bbf))
* **query:** Post::onlyIds(), ids in one light query ([25b8b89](https://github.com/idetik/coretik/commit/25b8b899c7fecd447ebfd43bc86d0e9a7eeec683))
* **testing:** integration testing kit for coretik projects ([0dd58ae](https://github.com/idetik/coretik/commit/0dd58aef56b0c6f2ea28edf4f353d40e0b9fefa5))

# [2.0.0](https://github.com/idetik/coretik/compare/v1.15.2...v2.0.0) (2026-11-26)


### Bug Fixes

* **forms:** min-size / max-size count characters, not bytes ([7a3ac6a](https://github.com/idetik/coretik/commit/7a3ac6ac79bff7025242d7b904667dc1719c4620))
* **models:** default meta values hooked on the builder meta type ([7651548](https://github.com/idetik/coretik/commit/7651548a74ebc8c7c12862f285cb41fce57e4d3c))
* query cache returned outdated results after writes ([f43ec3a](https://github.com/idetik/coretik/commit/f43ec3aca5e0ccd19e8ed2c06c4d271caf0b5bce)), closes [#15](https://github.com/idetik/coretik/issues/15)
* **release:** publish 2.0 prereleases as beta versions ([9806178](https://github.com/idetik/coretik/commit/9806178b010e07afee2d66e5d95d63bd590cf705))
* **users:** roles were saved on every admin request ([1ad1679](https://github.com/idetik/coretik/commit/1ad1679ebed8c8cf8cf4e6f0cdff26fa369e53a3))


### chore

* **deps:** update dependencies to their latest versions ([6fabc2d](https://github.com/idetik/coretik/commit/6fabc2d6783f982c31e641fad619bd9759c327ae))


* feat!: safer defaults for scripts loading and the schema viewer ([03b3532](https://github.com/idetik/coretik/commit/03b35325700ce0bda2ba4fa10cf6540cfe3389c6))
* feat!: model events no longer register WordPress hooks ([72f38d5](https://github.com/idetik/coretik/commit/72f38d556cd3e5da3b80bd748ab8fd67b53fa656)), closes [#16](https://github.com/idetik/coretik/issues/16)
* feat!: complete interfaces, fail loudly on unknown methods, empty PHPStan baseline ([89aac12](https://github.com/idetik/coretik/commit/89aac12067ee9f264cc01e2fff18828b63751951))
* fix!: date metas use the WordPress date format ([948e964](https://github.com/idetik/coretik/commit/948e9647a012c9fda524613093846933f0ac14d3))
* feat!: require PHP 8.2, illuminate/collections 11 or 12 and Carbon 3 ([b0c6b0b](https://github.com/idetik/coretik/commit/b0c6b0bb74d3c0ca110343ad784befd9d3a3ebd0))


### Features

* **admin:** Coretik menu gathering Schéma, Emails, File d'attente ([0ab5e8d](https://github.com/idetik/coretik/commit/0ab5e8d08680ae7bcf5559c7547938b856500556))
* **builders:** find handlers by class, endpoints by name ([1148b82](https://github.com/idetik/coretik/commit/1148b82c0e93bc629c906211158b17e635b9e88a))
* coretik() helper and Acorn compatibility ([2742886](https://github.com/idetik/coretik/commit/2742886f0679d42a78ec31f243b6e8dd8e1cc9e9))
* **email:** add a back-office viewer of the application emails ([973306e](https://github.com/idetik/coretik/commit/973306e9fcbfd88e5dfc65c24ed81c052173bcf8))
* Lazy forms ([48a0aa4](https://github.com/idetik/coretik/commit/48a0aa4fcb1b8d8aa94a8bfe172589b30681c6d2))
* **models:** add belongsToMany relationship through a pivot post type ([da86505](https://github.com/idetik/coretik/commit/da865055e1ab96a7f1530c0fc94e6bc1bd1bc639))
* **models:** add hasManyThrough, hasOneThrough and belongsToThrough relationships ([9f318c4](https://github.com/idetik/coretik/commit/9f318c48f6d1d66046e64d262b7e0c7af00db2fe))
* **models:** add quiet meta updates ([85628af](https://github.com/idetik/coretik/commit/85628af4515937ffa6b658f82300469592d23041))
* **models:** add ScheduledEventsHandler to trigger model events at a date ([f5acda5](https://github.com/idetik/coretik/commit/f5acda5b8f6201f576838764b465885bc6f0fd25))
* **models:** add ShadowTaxonomyHandler for a second post to post relationship ([d505633](https://github.com/idetik/coretik/commit/d5056331cc03aa703d53576614415e09bda09d90))
* **models:** endpoint handler with template, 404s and rules flush ([96a1c4f](https://github.com/idetik/coretik/commit/96a1c4f4dfa79f17843aee8774f283d4c4198c73))
* **queue:** back-office page ([6ee58c5](https://github.com/idetik/coretik/commit/6ee58c5ff60b57533ddb554c7ae8e71033aa7b31))
* **queue:** background jobs run by WP-Cron ([1c00f95](https://github.com/idetik/coretik/commit/1c00f9566929cd2718a186a4f582114afaf71636))
* **queue:** worker health panel in the back-office page ([17a3a0a](https://github.com/idetik/coretik/commit/17a3a0ad7c9e12d8932199ed3b35222528c36e25))
* relations diagram in the schema viewer ([586e8a1](https://github.com/idetik/coretik/commit/586e8a1a61d1f4130d73a0dc7d01edaed41ec538))
* **roles:** Registry::persist() saves the roles outside of the admin ([0f50fce](https://github.com/idetik/coretik/commit/0f50fce8443411ddb5907a34791e71bebdae10e1))
* **schema:** typed builders accessors ([ee58995](https://github.com/idetik/coretik/commit/ee58995ede1ecc18af95693c7cd9276b979733e6))
* show shadow taxonomies in the schema viewer ([44572a9](https://github.com/idetik/coretik/commit/44572a963a17929ce4217ffc4d8af978fd078f2c))


### Performance Improvements

* skip queries that cannot return any post ([7b97605](https://github.com/idetik/coretik/commit/7b9760527b9762f0160fd34c3c32d6a69011b6f7))


### BREAKING CHANGES

* **deps:** pelago/emogrifier ^8.2 requires sabberworm/php-css-parser ^9 and drops Symfony 4.4 and 6.0 to 6.2 components.

Co-Authored-By: Claude Opus 5.5 <noreply@anthropic.com>
* scripts enqueued with the assets loader are no longer async by default; the schema viewer is disabled without WP_DEBUG.

Co-Authored-By: Claude Opus 5.5 <noreply@anthropic.com>
* the protected hookName() and getInternalId() methods are removed; the Actions trait no longer uses the Hooks trait itself (models only).

Co-Authored-By: Claude Opus 5.5 <noreply@anthropic.com>
* interfaces declare new methods; unknown methods on App, builders and queries throw a BadMethodCallException; Query methods set/childOf/all/limit/in/notIn/not/whereMeta/whereTax have typed signatures; parent() returns ?Model.

Co-Authored-By: Claude Opus 5.5 <noreply@anthropic.com>
* date metas are stored as Y-m-d H:i:s instead of Y-m-d H:i:s.u.

Co-Authored-By: Claude Opus 5.5 <noreply@anthropic.com>
* PHP 8.2 is required; illuminate/collections ^11 || ^12 and nesbot/carbon ^3 replace ^10 and ^2. Carbon 3 diffIn*() methods return signed floats.

Co-Authored-By: Claude Opus 5.5 <noreply@anthropic.com>

# [2.0.0-beta.23](https://github.com/idetik/coretik/compare/v2.0.0-beta.22...v2.0.0-beta.23) (2026-11-26)


### Bug Fixes

* **forms:** min-size / max-size count characters, not bytes ([7a3ac6a](https://github.com/idetik/coretik/commit/7a3ac6ac79bff7025242d7b904667dc1719c4620))

# [2.0.0-beta.22](https://github.com/idetik/coretik/compare/v2.0.0-beta.21...v2.0.0-beta.22) (2026-11-10)


### Bug Fixes

* **models:** default meta values hooked on the builder meta type ([7651548](https://github.com/idetik/coretik/commit/7651548a74ebc8c7c12862f285cb41fce57e4d3c))

# [2.0.0-beta.21](https://github.com/idetik/coretik/compare/v2.0.0-beta.20...v2.0.0-beta.21) (2026-11-10)


### Features

* **admin:** Coretik menu gathering Schéma, Emails, File d'attente ([0ab5e8d](https://github.com/idetik/coretik/commit/0ab5e8d08680ae7bcf5559c7547938b856500556))

# [2.0.0-beta.20](https://github.com/idetik/coretik/compare/v2.0.0-beta.19...v2.0.0-beta.20) (2026-11-10)


### Features

* **queue:** worker health panel in the back-office page ([17a3a0a](https://github.com/idetik/coretik/commit/17a3a0ad7c9e12d8932199ed3b35222528c36e25))

# [2.0.0-beta.19](https://github.com/idetik/coretik/compare/v2.0.0-beta.18...v2.0.0-beta.19) (2026-11-10)


### Features

* **queue:** back-office page ([6ee58c5](https://github.com/idetik/coretik/commit/6ee58c5ff60b57533ddb554c7ae8e71033aa7b31))
* **queue:** background jobs run by WP-Cron ([1c00f95](https://github.com/idetik/coretik/commit/1c00f9566929cd2718a186a4f582114afaf71636))

# [2.0.0-beta.18](https://github.com/idetik/coretik/compare/v2.0.0-beta.17...v2.0.0-beta.18) (2026-11-05)


### Features

* Lazy forms ([48a0aa4](https://github.com/idetik/coretik/commit/48a0aa4fcb1b8d8aa94a8bfe172589b30681c6d2))

# [2.0.0-beta.17](https://github.com/idetik/coretik/compare/v2.0.0-beta.16...v2.0.0-beta.17) (2026-10-28)


### Features

* **roles:** Registry::persist() saves the roles outside of the admin ([0f50fce](https://github.com/idetik/coretik/commit/0f50fce8443411ddb5907a34791e71bebdae10e1))

# [2.0.0-beta.16](https://github.com/idetik/coretik/compare/v2.0.0-beta.15...v2.0.0-beta.16) (2026-10-27)


### Features

* **schema:** typed builders accessors ([ee58995](https://github.com/idetik/coretik/commit/ee58995ede1ecc18af95693c7cd9276b979733e6))

# [2.0.0-beta.15](https://github.com/idetik/coretik/compare/v2.0.0-beta.14...v2.0.0-beta.15) (2026-10-27)


### Features

* **builders:** find handlers by class, endpoints by name ([1148b82](https://github.com/idetik/coretik/commit/1148b82c0e93bc629c906211158b17e635b9e88a))

# [2.0.0-beta.14](https://github.com/idetik/coretik/compare/v2.0.0-beta.13...v2.0.0-beta.14) (2026-10-26)


### Features

* **models:** endpoint handler with template, 404s and rules flush ([96a1c4f](https://github.com/idetik/coretik/commit/96a1c4f4dfa79f17843aee8774f283d4c4198c73))

# [2.0.0-beta.13](https://github.com/idetik/coretik/compare/v2.0.0-beta.12...v2.0.0-beta.13) (2026-10-26)


### Features

* **email:** add a back-office viewer of the application emails ([973306e](https://github.com/idetik/coretik/commit/973306e9fcbfd88e5dfc65c24ed81c052173bcf8))

# [2.0.0-beta.12](https://github.com/idetik/coretik/compare/v2.0.0-beta.11...v2.0.0-beta.12) (2026-10-26)


### Bug Fixes

* **users:** roles were saved on every admin request ([1ad1679](https://github.com/idetik/coretik/commit/1ad1679ebed8c8cf8cf4e6f0cdff26fa369e53a3))

# [2.0.0-beta.11](https://github.com/idetik/coretik/compare/v2.0.0-beta.10...v2.0.0-beta.11) (2026-10-20)


### Features

* **models:** add quiet meta updates ([85628af](https://github.com/idetik/coretik/commit/85628af4515937ffa6b658f82300469592d23041))

# [2.0.0-beta.10](https://github.com/idetik/coretik/compare/v2.0.0-beta.9...v2.0.0-beta.10) (2026-10-15)


### Features

* **models:** add ScheduledEventsHandler to trigger model events at a date ([f5acda5](https://github.com/idetik/coretik/commit/f5acda5b8f6201f576838764b465885bc6f0fd25))

# [2.0.0-beta.9](https://github.com/idetik/coretik/compare/v2.0.0-beta.8...v2.0.0-beta.9) (2026-10-14)


### Performance Improvements

* skip queries that cannot return any post ([7b97605](https://github.com/idetik/coretik/commit/7b9760527b9762f0160fd34c3c32d6a69011b6f7))

# [2.0.0-beta.8](https://github.com/idetik/coretik/compare/v2.0.0-beta.7...v2.0.0-beta.8) (2026-10-13)


### Features

* show shadow taxonomies in the schema viewer ([44572a9](https://github.com/idetik/coretik/commit/44572a963a17929ce4217ffc4d8af978fd078f2c))

# [2.0.0-beta.7](https://github.com/idetik/coretik/compare/v2.0.0-beta.6...v2.0.0-beta.7) (2026-10-13)


### Features

* relations diagram in the schema viewer ([586e8a1](https://github.com/idetik/coretik/commit/586e8a1a61d1f4130d73a0dc7d01edaed41ec538))

# [2.0.0-beta.6](https://github.com/idetik/coretik/compare/v2.0.0-beta.5...v2.0.0-beta.6) (2026-10-13)


### Features

* **models:** add belongsToMany relationship through a pivot post type ([da86505](https://github.com/idetik/coretik/commit/da865055e1ab96a7f1530c0fc94e6bc1bd1bc639))

# [2.0.0-beta.5](https://github.com/idetik/coretik/compare/v2.0.0-beta.4...v2.0.0-beta.5) (2026-10-13)


### Features

* **models:** add ShadowTaxonomyHandler for a second post to post relationship ([d505633](https://github.com/idetik/coretik/commit/d5056331cc03aa703d53576614415e09bda09d90))

# [2.0.0-beta.4](https://github.com/idetik/coretik/compare/v2.0.0-beta.3...v2.0.0-beta.4) (2026-10-13)


### Features

* **models:** add hasManyThrough, hasOneThrough and belongsToThrough relationships ([9f318c4](https://github.com/idetik/coretik/commit/9f318c48f6d1d66046e64d262b7e0c7af00db2fe))

# [2.0.0-beta.3](https://github.com/idetik/coretik/compare/v2.0.0-beta.2...v2.0.0-beta.3) (2026-10-13)


### Bug Fixes

* modals did not open with data-modal (schema viewer) ([7d635ba](https://github.com/idetik/coretik/commit/7d635ba3948a6c3cdfe0f519f112b7a05560f5a2))

# [2.0.0-beta.2](https://github.com/idetik/coretik/compare/v2.0.0-beta.1...v2.0.0-beta.2) (2026-10-13)


### Bug Fixes

* empty option values were never updated by Option::set() ([c106935](https://github.com/idetik/coretik/commit/c106935bf4fcdeb41a22ff98f16bd04794c2f68c))

# [2.0.0-beta.1](https://github.com/idetik/coretik/compare/v1.15.0...v2.0.0-beta.1) (2026-10-09)


### Bug Fixes

* query cache returned outdated results after writes ([f43ec3a](https://github.com/idetik/coretik/commit/f43ec3aca5e0ccd19e8ed2c06c4d271caf0b5bce)), closes [#15](https://github.com/idetik/coretik/issues/15)
* **release:** publish 2.0 prereleases as beta versions ([9806178](https://github.com/idetik/coretik/commit/9806178b010e07afee2d66e5d95d63bd590cf705))


### chore

* **deps:** update dependencies to their latest versions ([6fabc2d](https://github.com/idetik/coretik/commit/6fabc2d6783f982c31e641fad619bd9759c327ae))


* feat!: safer defaults for scripts loading and the schema viewer ([03b3532](https://github.com/idetik/coretik/commit/03b35325700ce0bda2ba4fa10cf6540cfe3389c6))
* feat!: model events no longer register WordPress hooks ([72f38d5](https://github.com/idetik/coretik/commit/72f38d556cd3e5da3b80bd748ab8fd67b53fa656)), closes [#16](https://github.com/idetik/coretik/issues/16)
* feat!: complete interfaces, fail loudly on unknown methods, empty PHPStan baseline ([89aac12](https://github.com/idetik/coretik/commit/89aac12067ee9f264cc01e2fff18828b63751951))
* fix!: date metas use the WordPress date format ([948e964](https://github.com/idetik/coretik/commit/948e9647a012c9fda524613093846933f0ac14d3))
* feat!: require PHP 8.2, illuminate/collections 11 or 12 and Carbon 3 ([b0c6b0b](https://github.com/idetik/coretik/commit/b0c6b0bb74d3c0ca110343ad784befd9d3a3ebd0))


### Features

* coretik() helper and Acorn compatibility ([2742886](https://github.com/idetik/coretik/commit/2742886f0679d42a78ec31f243b6e8dd8e1cc9e9))


### BREAKING CHANGES

* **deps:** pelago/emogrifier ^8.2 requires sabberworm/php-css-parser ^9 and drops Symfony 4.4 and 6.0 to 6.2 components.
* scripts enqueued with the assets loader are no longer async by default; the schema viewer is disabled without WP_DEBUG.
* the protected hookName() and getInternalId() methods are removed; the Actions trait no longer uses the Hooks trait itself (models only).
* interfaces declare new methods; unknown methods on App, builders and queries throw a BadMethodCallException; Query methods set/childOf/all/limit/in/notIn/not/whereMeta/whereTax have typed signatures; parent() returns ?Model.
* date metas are stored as Y-m-d H:i:s instead of Y-m-d H:i:s.u.
* PHP 8.2 is required; illuminate/collections ^11 || ^12 and nesbot/carbon ^3 replace ^10 and ^2. Carbon 3 diffIn*() methods return signed floats.

# [2.0.0-next.7](https://github.com/idetik/coretik/compare/v2.0.0-next.6...v2.0.0-next.7) (2026-10-09)


### Bug Fixes

* **release:** publish 2.0 prereleases as beta versions ([9806178](https://github.com/idetik/coretik/commit/9806178b010e07afee2d66e5d95d63bd590cf705))

# [2.0.0-next.6](https://github.com/idetik/coretik/compare/v2.0.0-next.5...v2.0.0-next.6) (2026-10-09)


### chore

* **deps:** update dependencies to their latest versions ([6fabc2d](https://github.com/idetik/coretik/commit/6fabc2d6783f982c31e641fad619bd9759c327ae))


### BREAKING CHANGES

* **deps:** pelago/emogrifier ^8.2 requires sabberworm/php-css-parser ^9 and drops Symfony 4.4 and 6.0 to 6.2 components.

# [2.0.0-next.5](https://github.com/idetik/coretik/compare/v2.0.0-next.4...v2.0.0-next.5) (2026-10-09)


### Features

* coretik() helper and Acorn compatibility ([2742886](https://github.com/idetik/coretik/commit/2742886f0679d42a78ec31f243b6e8dd8e1cc9e9))

# [2.0.0-next.4](https://github.com/idetik/coretik/compare/v2.0.0-next.3...v2.0.0-next.4) (2026-10-09)


* feat!: safer defaults for scripts loading and the schema viewer ([03b3532](https://github.com/idetik/coretik/commit/03b35325700ce0bda2ba4fa10cf6540cfe3389c6))


### BREAKING CHANGES

* scripts enqueued with the assets loader are no longer async by default; the schema viewer is disabled without WP_DEBUG.

# [2.0.0-next.3](https://github.com/idetik/coretik/compare/v2.0.0-next.2...v2.0.0-next.3) (2026-10-09)


### Bug Fixes

* query cache returned outdated results after writes ([f43ec3a](https://github.com/idetik/coretik/commit/f43ec3aca5e0ccd19e8ed2c06c4d271caf0b5bce)), closes [#15](https://github.com/idetik/coretik/issues/15)


* feat!: model events no longer register WordPress hooks ([72f38d5](https://github.com/idetik/coretik/commit/72f38d556cd3e5da3b80bd748ab8fd67b53fa656)), closes [#16](https://github.com/idetik/coretik/issues/16)


### BREAKING CHANGES

* the protected hookName() and getInternalId() methods are removed; the Actions trait no longer uses the Hooks trait itself (models only).

# [2.0.0-next.2](https://github.com/idetik/coretik/compare/v2.0.0-next.1...v2.0.0-next.2) (2026-10-09)


* feat!: complete interfaces, fail loudly on unknown methods, empty PHPStan baseline ([89aac12](https://github.com/idetik/coretik/commit/89aac12067ee9f264cc01e2fff18828b63751951))


### BREAKING CHANGES

* interfaces declare new methods; unknown methods on App, builders and queries throw a BadMethodCallException; Query methods set/childOf/all/limit/in/notIn/not/whereMeta/whereTax have typed signatures; parent() returns ?Model.

# [2.0.0-next.1](https://github.com/idetik/coretik/compare/v1.15.0...v2.0.0-next.1) (2026-10-09)


* fix!: date metas use the WordPress date format ([948e964](https://github.com/idetik/coretik/commit/948e9647a012c9fda524613093846933f0ac14d3))
* feat!: require PHP 8.2, illuminate/collections 11 or 12 and Carbon 3 ([b0c6b0b](https://github.com/idetik/coretik/commit/b0c6b0bb74d3c0ca110343ad784befd9d3a3ebd0))


### BREAKING CHANGES

* date metas are stored as Y-m-d H:i:s instead of Y-m-d H:i:s.u.
* PHP 8.2 is required; illuminate/collections ^11 || ^12 and nesbot/carbon ^3 replace ^10 and ^2. Carbon 3 diffIn*() methods return signed floats.

## [1.15.2](https://github.com/idetik/coretik/compare/v1.15.1...v1.15.2) (2026-10-13)


### Bug Fixes

* modals did not open with data-modal (schema viewer) ([7d635ba](https://github.com/idetik/coretik/commit/7d635ba3948a6c3cdfe0f519f112b7a05560f5a2))

## [1.15.1](https://github.com/idetik/coretik/compare/v1.15.0...v1.15.1) (2026-10-12)


### Bug Fixes

* empty option values were never updated by Option::set() ([c106935](https://github.com/idetik/coretik/commit/c106935bf4fcdeb41a22ff98f16bd04794c2f68c))

# [1.15.0](https://github.com/idetik/coretik/compare/v1.14.1...v1.15.0) (2026-10-09)


### Bug Fixes

* allow_all roles missed the caps of new post types ([2c547bf](https://github.com/idetik/coretik/commit/2c547bf3e09c59846aff821eeb22acb985fcb9fc))
* disabled boolean form constraints crashed the validation ([2d320d5](https://github.com/idetik/coretik/commit/2d320d52ea702939813398995c4fd1ab34cfc124))
* embedToUrl() put personal data in URLs ([af6b3da](https://github.com/idetik/coretik/commit/af6b3da3f92f0549e1452a471f6caf199cac21b6))
* model events triggered twice with TriggerModelHooksHandler ([fe24ca0](https://github.com/idetik/coretik/commit/fe24ca001213b5e1bf79dcc3bf30059fcad86cdc))


### Features

* Query::total() returns the number of results for all pages ([c3721a5](https://github.com/idetik/coretik/commit/c3721a550fd165c1d20e8b82cf3d65da2b12c070))

## [1.14.1](https://github.com/idetik/coretik/compare/v1.14.0...v1.14.1) (2026-10-09)


### Bug Fixes

* bugs found by static analysis ([e544369](https://github.com/idetik/coretik/commit/e5443690081390139382fb80251abb73e205df6e))

# [1.14.0](https://github.com/idetik/coretik/compare/v1.13.7...v1.14.0) (2026-10-09)


### Bug Fixes

* escape array form values and notices messages ([529cfec](https://github.com/idetik/coretik/commit/529cfecf1f2228f06782b5d0a13e0027d8087f3c))
* file uploads only checked the content type against any allowed type ([e648338](https://github.com/idetik/coretik/commit/e6483381ddb9e3dcb98f2ca406ad55b0621e6481))
* forms ran their action on a forged nonce ([261a7bf](https://github.com/idetik/coretik/commit/261a7bfaf565c9a8122feceffb536729ad27b1a0))
* protected metas were not reliably guarded ([fa5d3e4](https://github.com/idetik/coretik/commit/fa5d3e49617898760438484a183eff239b4032d6))


### Features

* opt-in forms rate limit and words blacklist ([5ca78f6](https://github.com/idetik/coretik/commit/5ca78f6a8ab1576f2f3edd95d2e061df0f021f7d))

## [1.13.7](https://github.com/idetik/coretik/compare/v1.13.6...v1.13.7) (2026-10-09)


### Bug Fixes

* AJAX post queries exposed drafts and private posts ([e3bbf35](https://github.com/idetik/coretik/commit/e3bbf359ab46e7087afc81593a72ccf8f7dcc9a8))
* user roles registry deleted updated roles and flushed without nonce ([c863eb7](https://github.com/idetik/coretik/commit/c863eb7146d70ffe1b460a0ec3e06631d051b47f))

## [1.13.6](https://github.com/idetik/coretik/compare/v1.13.5...v1.13.6) (2026-10-09)


### Bug Fixes

* container defaults no longer override constructor values ([ca366b2](https://github.com/idetik/coretik/commit/ca366b246c6016002582c70ed3e21819b46456b3))
* key models cache by builder type and name ([4011690](https://github.com/idetik/coretik/commit/4011690e7f36ebfccb609df2ec8c71c9a958e2ce))
* model adapters meta handling and user / comment updates ([8f1eefc](https://github.com/idetik/coretik/commit/8f1eefcd6e4eb77d05798f2dd4250bfc96bbe9c9))
* remove sleep() on invalid nonce or spam in forms ([f0fad84](https://github.com/idetik/coretik/commit/f0fad846a9091f64b302e8468e58f1773e9492f8))
* Status builder could not be loaded ([36b1aca](https://github.com/idetik/coretik/commit/36b1acab008354665435e11a5d569417f54fa621))
* where() clauses were silently ignored ([c869d6e](https://github.com/idetik/coretik/commit/c869d6ed7b1871c3dd64a9ad809927820ed4f0f6))

## [1.13.5](https://github.com/idetik/coretik/compare/v1.13.4...v1.13.5) (2026-04-24)


### Bug Fixes

* PHP 8.4 compat ([9eb9f65](https://github.com/idetik/coretik/commit/9eb9f6503b735b108cfdff86492778835f94e43f))

## [1.13.4](https://github.com/idetik/coretik/compare/v1.13.3...v1.13.4) (2026-04-24)


### Bug Fixes

* PHP 8.4 compat ([221023e](https://github.com/idetik/coretik/commit/221023e7decfd4ec059dc63644f56bb63e06cfc8))

## [1.13.3](https://github.com/idetik/coretik/compare/v1.13.2...v1.13.3) (2026-04-20)


### Bug Fixes

* Bugfix php syntax ([08d3c42](https://github.com/idetik/coretik/commit/08d3c42322dc635f0ed2f5cb1fcc012bdba3065e))
* Sniff ([adfb157](https://github.com/idetik/coretik/commit/adfb157a9025a13dce368d5adc8e283df1c66e5d))

## [1.13.2](https://github.com/idetik/coretik/compare/v1.13.1...v1.13.2) (2025-08-22)


### Bug Fixes

* Add filter 'coretik/template/wrapper' to choose a custom base ([81bd13c](https://github.com/idetik/coretik/commit/81bd13cb716b0b04f0f8e9c067ad6d8034eb894b))


### Performance Improvements

* Bump dependencies ([765056c](https://github.com/idetik/coretik/commit/765056c266a76d0469156876e54f39a70969840f))

## [1.13.1](https://github.com/idetik/coretik/compare/v1.13.0...v1.13.1) (2025-02-27)


### Bug Fixes

* BuilderCollection resolver ([e9dd3d0](https://github.com/idetik/coretik/commit/e9dd3d0713ac157a2a4cc1721cf2b1e0b73ccaf8))

# [1.13.0](https://github.com/idetik/coretik/compare/v1.12.3...v1.13.0) (2025-02-26)


### Features

* make modular assets loader from native WP 6.7 flow ([cb7909c](https://github.com/idetik/coretik/commit/cb7909c400a7cdc99289d636f65f43f6489a348d))

## [1.12.3](https://github.com/idetik/coretik/compare/v1.12.2...v1.12.3) (2024-11-15)


### Bug Fixes

* query helper ([720a93c](https://github.com/idetik/coretik/commit/720a93c91a2145f92597212fe743caa94ccfd3c8))

## [1.12.2](https://github.com/idetik/coretik/compare/v1.12.1...v1.12.2) (2024-10-30)


### Bug Fixes

* Fix initializable trait ([a8d22ff](https://github.com/idetik/coretik/commit/a8d22ff6a0c8ab254ea17543d8d880ba6d3a6eef))

## [1.12.1](https://github.com/idetik/coretik/compare/v1.12.0...v1.12.1) (2024-10-28)


### Bug Fixes

* Model action system is on ([902a213](https://github.com/idetik/coretik/commit/902a21373df1ecc418635d7994f39f195cc3e777))

# [1.12.0](https://github.com/idetik/coretik/compare/v1.11.4...v1.12.0) (2024-10-25)


### Features

* Add models archiving events ([f875fec](https://github.com/idetik/coretik/commit/f875fec6ca4fd378f5259ff3b6fd41c183f82ab1))

## [1.11.4](https://github.com/idetik/coretik/compare/v1.11.3...v1.11.4) (2024-10-23)


### Bug Fixes

* Add Utils method Classes::basename ([3553701](https://github.com/idetik/coretik/commit/35537014c95cbb6ade958b94c1141a8742e6bfe0))

## [1.11.3](https://github.com/idetik/coretik/compare/v1.11.2...v1.11.3) (2024-10-20)


### Bug Fixes

* Refact form constraints & add wp hooks ([b2fb1d4](https://github.com/idetik/coretik/commit/b2fb1d4ba53cb007a94eac6e53e7849ffda7904c))

## [1.11.2](https://github.com/idetik/coretik/compare/v1.11.1...v1.11.2) (2024-10-19)


### Bug Fixes

* Make bootIfNotBooted method as public ([9d726df](https://github.com/idetik/coretik/commit/9d726df3cfe20d58ca6660b911d85660f8395b63))

## [1.11.1](https://github.com/idetik/coretik/compare/v1.11.0...v1.11.1) (2024-10-18)


### Bug Fixes

* Fix async form return template view ([caecd18](https://github.com/idetik/coretik/commit/caecd1854429cc300a58da90c65aba2f2008cd3c))

# [1.11.0](https://github.com/idetik/coretik/compare/v1.10.2...v1.11.0) (2024-10-16)


### Features

* Add boot<Trait>Once method to manage global WP hooks ([ad3a735](https://github.com/idetik/coretik/commit/ad3a735c8c63a450fb25284efe055d20696a21a5))

## [1.10.2](https://github.com/idetik/coretik/compare/v1.10.1...v1.10.2) (2024-10-04)


### Bug Fixes

* Enhance php interface & clean code ([f3f483c](https://github.com/idetik/coretik/commit/f3f483c8bc74bab3c7f61ef2b9df8915c3dc0f00))
* Populate builder interface ([c5d9d3b](https://github.com/idetik/coretik/commit/c5d9d3b075dc214729b31ae3a18dc762a7ca55d1))
* Populate builder interface ([486723a](https://github.com/idetik/coretik/commit/486723ab5448925b858e398b37d3a644e43b90bc))
* Refacto builder handlers & provide an abstract handler ([6a08b78](https://github.com/idetik/coretik/commit/6a08b785632c1e0847a8aa54d1bbf8d6ce1d4c27))

## [1.10.1](https://github.com/idetik/coretik/compare/v1.10.0...v1.10.1) (2024-10-02)


### Bug Fixes

* bump composer dependencies ([98eb135](https://github.com/idetik/coretik/commit/98eb135438d4ec615e88c6a7b303b83188397687))

# [1.10.0](https://github.com/idetik/coretik/compare/v1.9.2...v1.10.0) (2024-10-02)


### Features

* Modal service ([bfc0b53](https://github.com/idetik/coretik/commit/bfc0b531243849a8154324120771b289b7f1d277))

## [1.9.2](https://github.com/idetik/coretik/compare/v1.9.1...v1.9.2) (2023-12-26)


### Bug Fixes

* PostModel get_the_content ([e5f75c3](https://github.com/idetik/coretik/commit/e5f75c3cf52f11e1d465768b7e2f61b4f8bc636c))

## [1.9.1](https://github.com/idetik/coretik/compare/v1.9.0...v1.9.1) (2023-12-11)


### Bug Fixes

* Core term query, fix not_in context ([b799ce0](https://github.com/idetik/coretik/commit/b799ce014648d7230595d3a628576684c21f5be5))

# [1.9.0](https://github.com/idetik/coretik/compare/v1.8.3...v1.9.0) (2023-10-25)


### Bug Fixes

* use vcs repo (webos burner email providers) ([0932670](https://github.com/idetik/coretik/commit/0932670dc9684c2937ff04fb4de9e5262413bc5a))


### Features

* Add BelongsToHandler ([28d8a3c](https://github.com/idetik/coretik/commit/28d8a3c3073783762a5ff0b0d6147fbe5f9fcd0f))
* Add BelongsToHandler ([9f5598d](https://github.com/idetik/coretik/commit/9f5598de74cbd15872ad4602170200514cc30528))
* Add CountPostHandler ([55ba409](https://github.com/idetik/coretik/commit/55ba40900ec2207b07730121e739cc22af82e511))
* Add EndpointHandler ([28abc82](https://github.com/idetik/coretik/commit/28abc8243b28162c50bc0e9744e87bb9606e1c92))
* Add Globalis Transient Cache package and use it for nav menu ([69ed9c7](https://github.com/idetik/coretik/commit/69ed9c75a651db4de3b85f56c395e728776218e6))
* Add PostStatusArchiveHandler ([4a2a22c](https://github.com/idetik/coretik/commit/4a2a22cd2c2b4b975769cb27e9bc095b2ee4ac18))
* Add TriggerModelHooksHandler ([020e83c](https://github.com/idetik/coretik/commit/020e83cc4c0804f35330ac7a1b489c14985cffe8))

## [1.8.3](https://github.com/idetik/coretik/compare/v1.8.2...v1.8.3) (2023-10-09)


### Bug Fixes

* Coretik Hooks trait method facto ([9395487](https://github.com/idetik/coretik/commit/9395487b44342f41a7a7d52e4532deb56d8a571f))

## [1.8.2](https://github.com/idetik/coretik/compare/v1.8.1...v1.8.2) (2023-10-09)


### Bug Fixes

* Coretik core action exception ([9083c95](https://github.com/idetik/coretik/commit/9083c95c1ba9f44b40712eb50a04c98bef1b8284))

## [1.8.1](https://github.com/idetik/coretik/compare/v1.8.0...v1.8.1) (2023-09-26)


### Bug Fixes

* Form service : fix file constraint ([c8b6804](https://github.com/idetik/coretik/commit/c8b680474e122d96c29a92a136ab474e6d4417f1))

# [1.8.0](https://github.com/idetik/coretik/compare/v1.7.2...v1.8.0) (2023-09-13)


### Bug Fixes

* Asset loader deferred style ([7c8a529](https://github.com/idetik/coretik/commit/7c8a529b5b0c752d9d292547d1ec7d16b2f949bb))
* Fix to string formater in the schema viewer service ([470219b](https://github.com/idetik/coretik/commit/470219bbe5190070251cf4064659837a095a0c91))
* Set taxonomy args 'publicly_queryable' to false if 'public' defined to false ([9250af2](https://github.com/idetik/coretik/commit/9250af2ae321f78f71c5d46f6f600589e3f7cc77))


### Features

* Models factories & querier configuration is easier. Models doesn't need constructors anymore ([dc21fa4](https://github.com/idetik/coretik/commit/dc21fa4594e4c6cd19fa8cd166250ae9e6b239b2))
* String util class provide a 'toString' method from mixed parameter ([e3cad3e](https://github.com/idetik/coretik/commit/e3cad3eb1c9a6a418aba10d493c4a5fa9fb23519))

## [1.7.2](https://github.com/idetik/coretik/compare/v1.7.1...v1.7.2) (2023-09-04)


### Bug Fixes

* README ([5d0f68e](https://github.com/idetik/coretik/commit/5d0f68e2b2b55a339b327b2933675382a1ab1679))

## [1.7.1](https://github.com/idetik/coretik/compare/v1.7.0...v1.7.1) (2023-08-31)


### Bug Fixes

* README ([c6e4057](https://github.com/idetik/coretik/commit/c6e4057d8c1cde830ce0c0a537b82797603e882e))

# [1.7.0](https://github.com/idetik/coretik/compare/v1.6.2...v1.7.0) (2023-08-31)


### Bug Fixes

* Enhance used namespaces in Schema.php ([136853c](https://github.com/idetik/coretik/commit/136853ca01cb2e2826e45c7d347a5bf071a247f6))
* Fix php error on schema viewer (taxonomy single) ([558f4d7](https://github.com/idetik/coretik/commit/558f4d7abde5d4d1c5c6b6860d2ece7ee3057737))


### Features

* Add a maker to create builders ([2f694fa](https://github.com/idetik/coretik/commit/2f694fac0ad9fe8b39c16a29e02c83777c7d40e6))
* README ([03d5792](https://github.com/idetik/coretik/commit/03d5792e3bc0bda17d7918d0b13d712c77c938b2))

## [1.6.2](https://github.com/idetik/coretik/compare/v1.6.1...v1.6.2) (2023-08-30)


### Bug Fixes

* WP Post query adapter, fix context post__in with many conditions ([d237cf2](https://github.com/idetik/coretik/commit/d237cf25632e1edfc6bc3ff443cbc1be3d99e164))

## [1.6.1](https://github.com/idetik/coretik/compare/v1.6.0...v1.6.1) (2023-06-23)


### Bug Fixes

* remove unused context property from Form Service ([8a640c5](https://github.com/idetik/coretik/commit/8a640c5689539372289c902b6f193354b90bb1f6))

# [1.6.0](https://github.com/idetik/coretik/compare/v1.5.7...v1.6.0) (2023-06-15)


### Features

* Enable actions system ([1a73d68](https://github.com/idetik/coretik/commit/1a73d68cf4a0a380305f2afaeaf56a5825025757))

## [1.5.7](https://github.com/idetik/coretik/compare/v1.5.6...v1.5.7) (2023-06-05)


### Bug Fixes

* TaxonomyClause query include_children ([e7acbf2](https://github.com/idetik/coretik/commit/e7acbf2cbd9fd546abe6008991e0505d6b83a132))

## [1.5.6](https://github.com/idetik/coretik/compare/v1.5.5...v1.5.6) (2023-06-04)


### Bug Fixes

* AcfFields trait resolve model id ([c611ae8](https://github.com/idetik/coretik/commit/c611ae8671175b5c034b2dbc30f1a352093a9bfc))

## [1.5.5](https://github.com/idetik/coretik/compare/v1.5.4...v1.5.5) (2023-05-10)


### Bug Fixes

* Forms service add custom message support on choice late constraint ([41a3144](https://github.com/idetik/coretik/commit/41a31445b82a85a8f94689691a859c05025c8090))

## [1.5.4](https://github.com/idetik/coretik/compare/v1.5.3...v1.5.4) (2023-05-05)


### Bug Fixes

* Forms service fix choice constraint ([2c7f9c2](https://github.com/idetik/coretik/commit/2c7f9c26ebdc328faa026402a163a58c29845d78))

## [1.5.3](https://github.com/idetik/coretik/compare/v1.5.2...v1.5.3) (2023-05-05)


### Bug Fixes

* Forms service fix default value from rules ([5aa4e04](https://github.com/idetik/coretik/commit/5aa4e042270140119eae35267f1481f50c79c9aa))

## [1.5.2](https://github.com/idetik/coretik/compare/v1.5.1...v1.5.2) (2023-05-03)


### Bug Fixes

* Forms service enhance dates constraints ([f6b108e](https://github.com/idetik/coretik/commit/f6b108eaaa820ba50b8ac4ce826d893c191412bc))

## [1.5.1](https://github.com/idetik/coretik/compare/v1.5.0...v1.5.1) (2023-05-02)


### Bug Fixes

* Fix queries context in ([3b67fba](https://github.com/idetik/coretik/commit/3b67fba695bbb92a62762ec7b1cd012c906a461e))

# [1.5.0](https://github.com/idetik/coretik/compare/v1.4.8...v1.5.0) (2023-04-20)


### Features

* add parent method on post & term model ([4b0fb5b](https://github.com/idetik/coretik/commit/4b0fb5b31e77a403e9162ec4bdd7d6b98c158aa4))

## [1.4.8](https://github.com/idetik/coretik/compare/v1.4.7...v1.4.8) (2023-04-19)


### Bug Fixes

* Traits namespace namings & use mediator in model factory to set name on creating ([6d14f7f](https://github.com/idetik/coretik/commit/6d14f7f8b71ebf4460e9b1f2633d6ce82aa815f3))

## [1.4.7](https://github.com/idetik/coretik/compare/v1.4.6...v1.4.7) (2023-04-18)


### Bug Fixes

* fix handlers loading ([bd9f332](https://github.com/idetik/coretik/commit/bd9f332b28c71c8ba1983d90596e81f8e3908052))

## [1.4.6](https://github.com/idetik/coretik/compare/v1.4.5...v1.4.6) (2023-04-18)


### Bug Fixes

* lazy load handlers guard & defaultMetaValue only if needed ([7a2aeb1](https://github.com/idetik/coretik/commit/7a2aeb14b22a583efd64aae6dcbbd4d39d1f2b12))

## [1.4.5](https://github.com/idetik/coretik/compare/v1.4.4...v1.4.5) (2023-04-17)


### Bug Fixes

* Core query adapter, fix context in/not_in (wp query) ([61a399c](https://github.com/idetik/coretik/commit/61a399c4df266411334d213460d958ad7d8faab3))

## [1.4.4](https://github.com/idetik/coretik/compare/v1.4.3...v1.4.4) (2023-04-14)


### Bug Fixes

* add cacheless method in queries adapters ([3c68b4f](https://github.com/idetik/coretik/commit/3c68b4ff6fb1f89cc58b81a5f75bc7fe89c60c08))

## [1.4.3](https://github.com/idetik/coretik/compare/v1.4.2...v1.4.3) (2023-04-10)


### Bug Fixes

* Form service : enhance prefillable fields feature ([2b25774](https://github.com/idetik/coretik/commit/2b257748eacf45b12df82150cf927228507b8928))

## [1.4.2](https://github.com/idetik/coretik/compare/v1.4.1...v1.4.2) (2023-04-08)


### Bug Fixes

* Form service: fix set value from templating ([2c5bd1d](https://github.com/idetik/coretik/commit/2c5bd1da8417159ef8de900c8232b92aaee1d28f))

## [1.4.1](https://github.com/idetik/coretik/compare/v1.4.0...v1.4.1) (2023-04-07)


### Bug Fixes

* PHP 8.2 support ([b4de2b3](https://github.com/idetik/coretik/commit/b4de2b3b64036a2d4b3f91ba5cf40b6a61e62e17))

# [1.4.0](https://github.com/idetik/coretik/compare/v1.3.15...v1.4.0) (2023-04-07)


### Features

* Upgrade dependencies & support PHP 8.2 ([f1bc9c0](https://github.com/idetik/coretik/commit/f1bc9c08be232f9a6ec6d56a591baa5ce0d0a646))

## [1.3.15](https://github.com/idetik/coretik/compare/v1.3.14...v1.3.15) (2023-03-26)


### Bug Fixes

* add alias term query relationship belongsTo() ([b26e351](https://github.com/idetik/coretik/commit/b26e3516b019c9fc7f2a20307941988db8c633ca))
* add post query tools to disable term/post meta cache ([f4ca3e8](https://github.com/idetik/coretik/commit/f4ca3e8a53ba4a6e213493c85901e0a2b262aee2))

## [1.3.14](https://github.com/idetik/coretik/compare/v1.3.13...v1.3.14) (2023-03-18)


### Bug Fixes

* Handlers AcfProtectFieldsHandler, provide old value from get_field provider instead model getter ([70c823b](https://github.com/idetik/coretik/commit/70c823b7db8bd63082e36b429fb851170b6d7489))

## [1.3.13](https://github.com/idetik/coretik/compare/v1.3.12...v1.3.13) (2023-03-16)


### Bug Fixes

* Forms add form refreshing condition ([10be9d1](https://github.com/idetik/coretik/commit/10be9d1ae6293e25a1d9bc59db5e217b570fbc21))

## [1.3.12](https://github.com/idetik/coretik/compare/v1.3.11...v1.3.12) (2023-03-16)


### Bug Fixes

* add Utils functions to handle string brackets ([bf4bf2a](https://github.com/idetik/coretik/commit/bf4bf2a42d6e48df887c8d63fc7290453320b4ed))

## [1.3.11](https://github.com/idetik/coretik/compare/v1.3.10...v1.3.11) (2023-03-03)


### Bug Fixes

* Schemaviewer taxonomy-single format value ([39990d2](https://github.com/idetik/coretik/commit/39990d282289dcc69f516ddf64922a3ee9bfab1e))

## [1.3.10](https://github.com/idetik/coretik/compare/v1.3.9...v1.3.10) (2023-03-03)


### Bug Fixes

* Schemaviewer taxonomy-single format value ([ec2ae50](https://github.com/idetik/coretik/commit/ec2ae50e241db8412741a3c3ffd1a449cc0c3874))

## [1.3.9](https://github.com/idetik/coretik/compare/v1.3.8...v1.3.9) (2023-02-21)


### Bug Fixes

* collection makeTree error ([186442c](https://github.com/idetik/coretik/commit/186442cf0d36fe65abe94bcdfe925a06ddb622f2))

## [1.3.8](https://github.com/idetik/coretik/compare/v1.3.7...v1.3.8) (2023-02-18)


### Bug Fixes

* Relationship hasMany can return querier object ([4b1ac1e](https://github.com/idetik/coretik/commit/4b1ac1e708ac6aa18bfa501df73bd9e26c254b4d))

## [1.3.7](https://github.com/idetik/coretik/compare/v1.3.6...v1.3.7) (2023-02-17)


### Bug Fixes

* UX/Table add href on filters ([13b66ac](https://github.com/idetik/coretik/commit/13b66acb8333775b0af4711591c083f0ba7bd2e1))

## [1.3.6](https://github.com/idetik/coretik/compare/v1.3.5...v1.3.6) (2023-02-15)


### Bug Fixes

* Add parent setter, check wp_object is set ([678e2bd](https://github.com/idetik/coretik/commit/678e2bd2054e8be37ac38d8d931ea0a1ca1a3ac3))

## [1.3.5](https://github.com/idetik/coretik/compare/v1.3.4...v1.3.5) (2023-02-15)


### Bug Fixes

* Add model parent setter ([c4d56de](https://github.com/idetik/coretik/commit/c4d56de2a01c06486566d42d7334db0355ab7ec1))

## [1.3.4](https://github.com/idetik/coretik/compare/v1.3.3...v1.3.4) (2023-02-13)


### Bug Fixes

* Add model parent setter && resolve builder from schema ([5ef6087](https://github.com/idetik/coretik/commit/5ef60876259868ee9cf6662c4517f9abdfc7f0b2))

## [1.3.3](https://github.com/idetik/coretik/compare/v1.3.2...v1.3.3) (2023-02-13)


### Bug Fixes

* Taxonomy builder, fix multiple object type ([7cde2d5](https://github.com/idetik/coretik/commit/7cde2d55f068efefcab0a6f9063fbd0fb77a857d))

## [1.3.2](https://github.com/idetik/coretik/compare/v1.3.1...v1.3.2) (2023-02-07)


### Bug Fixes

* Forms service fix initialization ([59215bd](https://github.com/idetik/coretik/commit/59215bdb85d7e5da0a7e031dbe1fd9ea7bdc69b2))

## [1.3.1](https://github.com/idetik/coretik/compare/v1.3.0...v1.3.1) (2023-01-24)


### Bug Fixes

* Enhance debug benchmark ([95668f8](https://github.com/idetik/coretik/commit/95668f86cb1a6a8239bb68cd67ece605fd341a81))

# [1.3.0](https://github.com/idetik/coretik/compare/v1.2.17...v1.3.0) (2023-01-24)


### Bug Fixes

* acf protect field handler, return value missed ([49abc28](https://github.com/idetik/coretik/commit/49abc2897173e0ee7089fb481520e3d74e1f62d2))
* Fix key name on saveMeta ([af4186e](https://github.com/idetik/coretik/commit/af4186e423620091ba7e82178f17487a192bc3be))
* Fix retur values with models relationships ([3882657](https://github.com/idetik/coretik/commit/3882657146888f8238edf825cfd424a9f8a7de75))
* Some fixes with models ([caf6af9](https://github.com/idetik/coretik/commit/caf6af9c0f65ee4cdf8e24c737f9ec13f21ff11b))


### Features

* Enhance relationship between models ([56f1103](https://github.com/idetik/coretik/commit/56f11039ca69af34a36d598fc4a9ca4592fba765))
* Enhance relationship between models ([7d14f70](https://github.com/idetik/coretik/commit/7d14f70bb6b02fde4862b78b7d683e0e7061fa96))

## [1.2.17](https://github.com/idetik/coretik/compare/v1.2.16...v1.2.17) (2023-01-16)


### Bug Fixes

* Fix notices service, support php 8.1 ([16a10d7](https://github.com/idetik/coretik/commit/16a10d7bc3a8369c426355fb01bcbfe2689797b9))

## [1.2.16](https://github.com/idetik/coretik/compare/v1.2.15...v1.2.16) (2023-01-11)


### Bug Fixes

* Fix query lazycollection instanciation ([379749d](https://github.com/idetik/coretik/commit/379749d3b6e43c59cfd881327a968dc33d695de0))

## [1.2.15](https://github.com/idetik/coretik/compare/v1.2.14...v1.2.15) (2023-01-10)


### Bug Fixes

* add Debug class with benchmark service ([c4ba475](https://github.com/idetik/coretik/commit/c4ba47555f0c95837a7480564637610286a9a241))

## [1.2.14](https://github.com/idetik/coretik/compare/v1.2.13...v1.2.14) (2023-01-10)


### Bug Fixes

* Add querier return lazycollection ([8a0b478](https://github.com/idetik/coretik/commit/8a0b478c8c3b3c2407437d9b53833e1fbe054f1b))

## [1.2.13](https://github.com/idetik/coretik/compare/v1.2.12...v1.2.13) (2023-01-10)


### Bug Fixes

* Optimize perf in metable trait ([6fef7dd](https://github.com/idetik/coretik/commit/6fef7dd3103654aafb287f16bae01f685c829a94))

## [1.2.12](https://github.com/idetik/coretik/compare/v1.2.11...v1.2.12) (2023-01-07)


### Bug Fixes

* Acf protect field acfe_daterage_picker ([f121b9d](https://github.com/idetik/coretik/commit/f121b9ddd211b73e8420e0d0adbab32563280cb4))

## [1.2.11](https://github.com/idetik/coretik/compare/v1.2.10...v1.2.11) (2023-01-05)


### Bug Fixes

* Acf protect field taxonomy ([9653e41](https://github.com/idetik/coretik/commit/9653e4139be6ceec1ce8bfe0bff737f180f05a8b))

## [1.2.10](https://github.com/idetik/coretik/compare/v1.2.9...v1.2.10) (2022-12-29)


### Bug Fixes

* ACF protect field repeater && fix event select2 onchange ([073d74d](https://github.com/idetik/coretik/commit/073d74d0dbcbc6403926e0bf200482d39a729ed1))
* ACF protect field select2 ([c4fdb8d](https://github.com/idetik/coretik/commit/c4fdb8ddb4111b3123b0b46c297dbd7604733172))

## [1.2.9](https://github.com/idetik/coretik/compare/v1.2.8...v1.2.9) (2022-12-08)


### Bug Fixes

* meta method, don't return default meta value if meta empty. Default meta handle this job ([6c83951](https://github.com/idetik/coretik/commit/6c8395162827b8882e64def512fae4b1ef045a96))

## [1.2.8](https://github.com/idetik/coretik/compare/v1.2.7...v1.2.8) (2022-12-08)


### Bug Fixes

* Default metadata handler, make array if meta single is false ([62ace62](https://github.com/idetik/coretik/commit/62ace6292da60b5bdc1c40d5a5f0b853371a2d59))

## [1.2.7](https://github.com/idetik/coretik/compare/v1.2.6...v1.2.7) (2022-12-07)


### Bug Fixes

* Model relationship belongsTo return null if no parent ([c30e04f](https://github.com/idetik/coretik/commit/c30e04f5ea8067d448df817c92dc0f7991876cc8))

## [1.2.6](https://github.com/idetik/coretik/compare/v1.2.5...v1.2.6) (2022-12-07)


### Bug Fixes

* Query add count method ([3185724](https://github.com/idetik/coretik/commit/3185724c00cc0a56a3a2f3d2ed92d9aae6a919d0))

## [1.2.5](https://github.com/idetik/coretik/compare/v1.2.4...v1.2.5) (2022-12-06)


### Bug Fixes

* AcfProtectFieldsHandler add types support ([cc119fa](https://github.com/idetik/coretik/commit/cc119fa72d5e6819b4907d144b4a9c65d0cd6424))

## [1.2.4](https://github.com/idetik/coretik/compare/v1.2.3...v1.2.4) (2022-12-05)


### Bug Fixes

* Schema viwer post type view ([740851a](https://github.com/idetik/coretik/commit/740851a3cc12bf56211bdde67eb99631cb833678))

## [1.2.3](https://github.com/idetik/coretik/compare/v1.2.2...v1.2.3) (2022-12-03)


### Bug Fixes

* Register taxonomy action : add is_femininus option ([514a41f](https://github.com/idetik/coretik/commit/514a41f65884302f64ec791d5131362ed91c0e1b))

## [1.2.2](https://github.com/idetik/coretik/compare/v1.2.1...v1.2.2) (2022-12-02)


### Bug Fixes

* Fix post model adpater : get post meta ([08ef5cd](https://github.com/idetik/coretik/commit/08ef5cdb96f0c8a5ba944baeab5dc6766e1710c4))

## [1.2.1](https://github.com/idetik/coretik/compare/v1.2.0...v1.2.1) (2022-12-02)


### Bug Fixes

* Metable trait rstur meta raw format ([5652a16](https://github.com/idetik/coretik/commit/5652a16b04bcba9c12c0b32ddc48454c5a47f5b0))
* Relationship set query to return all results ([f614197](https://github.com/idetik/coretik/commit/f614197f3418d6cfbe5578c68f05cbad5c9ca19c))

# [1.2.0](https://github.com/idetik/coretik/compare/v1.1.4...v1.2.0) (2022-12-01)


### Bug Fixes

* Add refresh option on model factory ([bccd127](https://github.com/idetik/coretik/commit/bccd1273e6d1184862e1f2ae27c0570bc25127bc))
* Allow to give classname to builder handlers ([3c3a6a0](https://github.com/idetik/coretik/commit/3c3a6a0e7245562ba461f9bff9e3a4e956b99953))
* Schema viewer post-type-single, taxonomy display list ([ed23f7d](https://github.com/idetik/coretik/commit/ed23f7d639486b0fb135dfedfc7220cb19cb2336))


### Features

* Add Relationships feature ([2617fd3](https://github.com/idetik/coretik/commit/2617fd36445e522ca9b0d2f1daa1efb175f7ce19))

## [1.1.4](https://github.com/idetik/coretik/compare/v1.1.3...v1.1.4) (2022-11-24)


### Bug Fixes

* Dump closure utils fixes ([ff26fb1](https://github.com/idetik/coretik/commit/ff26fb15a8647207e0b66dfa3c2091c8b3fedb52))

## [1.1.3](https://github.com/idetik/coretik/compare/v1.1.2...v1.1.3) (2022-11-24)


### Bug Fixes

* Metable trait, fix return type (collection to array) ([861fc63](https://github.com/idetik/coretik/commit/861fc63cd2119441c20f6f467262f0caf2a5b84e))

## [1.1.2](https://github.com/idetik/coretik/compare/v1.1.1...v1.1.2) (2022-11-22)


### Bug Fixes

* Collection errors ([9646cd6](https://github.com/idetik/coretik/commit/9646cd66d2842045de9f269e5544116344156761))

## [1.1.1](https://github.com/idetik/coretik/compare/v1.1.0...v1.1.1) (2022-11-18)


### Bug Fixes

* Notice error add constant TYPE ([c021eca](https://github.com/idetik/coretik/commit/c021eca61df8d756a5d1436e3582aa3cae21bf7f))

# [1.1.0](https://github.com/idetik/coretik/compare/v1.0.1...v1.1.0) (2022-11-17)


### Bug Fixes

* Add App settings in DI ([1743f3c](https://github.com/idetik/coretik/commit/1743f3ce41edc0afdeb37785a13870e7d1e6ad33))
* Add NoticeInfo ([af6e1da](https://github.com/idetik/coretik/commit/af6e1da884f72a7681349ef478e65f26f861fec9))
* Add notices service in app autorun ([e7eee33](https://github.com/idetik/coretik/commit/e7eee339b170d7136412938a5d8f51bf3aee4259))
* Add wp action hook on app::init ([49506b0](https://github.com/idetik/coretik/commit/49506b02ef0a815b74239477c681c0bd3c5c6f0a))
* Add wp hook action coretik/container/construct ([a095279](https://github.com/idetik/coretik/commit/a095279605e8ef4360bb872400629b26301d65f4))
* Fix return value from Model handler AcfProtectFieldsHandler ([ffe5eac](https://github.com/idetik/coretik/commit/ffe5eac3d04577275d66c0da46f99f712dcf440f))
* Listen notices container in app init ([de3bc3b](https://github.com/idetik/coretik/commit/de3bc3bf7cbbb513f8468eddaf323eca9cb558da))
* Notices container, CLI initialization ([c5bde15](https://github.com/idetik/coretik/commit/c5bde15290b7f04120f84c5d94d7fc6e81f8e253))
* notices service ([4c532d4](https://github.com/idetik/coretik/commit/4c532d4a51b835f17c0300f383d01baf0bcccf09))
* Service notices: add warning type ([6c82111](https://github.com/idetik/coretik/commit/6c8211121cf3fc9d9e2cee2843f0f9ba471a8b59))
* Set WP_CLI notices observer ([494a7f7](https://github.com/idetik/coretik/commit/494a7f7cf5d3f8e8bcee01f8c87160892e0d3dca))


### Features

* move to Illuminate/collection ([55c240e](https://github.com/idetik/coretik/commit/55c240e0dc5151bd84a5fb44e80ea53347165784))

# [1.0.1](https://github.com/idetik/coretik/compare/v1.0.0...v2.0.0) (2022-11-08)


### Features

* App initialization autorun ([35e0455](https://github.com/idetik/coretik/commit/35e0455b0449591ffbeadf489bc80eb62063df1f))
* App autorun init() where run() called. Some WP Hooks will be trigger to regsiter common config. Be carefull to not call twice in your theme or plugin, or disabled them with wp filters if needed.

# 1.0.0 (2022-11-07)
