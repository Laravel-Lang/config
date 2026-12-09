<?php

declare(strict_types=1);

return [
    /*
     * Lists the translation styles in the order they are applied to each dictionary.
     * Later styles override matching keys from earlier styles. If `default` is
     * omitted, Publisher adds it at the beginning.
     *
     * Available from the `box`: `default`, `inline`, `informal`
     */

    'styles' => [
        'default',
    ],

    /*
     * Keeps the attributes section in published validation.php files flat, so
     * keys such as `meta_data.hq` and `meta_data.hq.city` can both have labels.
     */

    'dotted_validation_attributes' => false,

    /*
     * Maps canonical locale codes to aliases used by your application.
     * Published translations use the canonical codes.
     *
     * @see https://laravel-lang.com/configure#locale-aliases
     */

    'aliases' => [
        // \LaravelLang\LocaleList\Locale::German->value => 'de-DE',
        // \LaravelLang\LocaleList\Locale::GermanSwitzerland->value => 'de-CH',
    ],

    /*
     * Excludes source files, style dictionaries, and publication targets from publishing.
     * Use `*` wildcards in case-insensitive patterns matched against full paths
     * with `/` separators.
     * These exclusions take precedence over `force`.
     */

    'skip' => [
        // '*/http-statuses.php',
        // '*/de/http-statuses.php',
        // '*/lang/de/http-statuses.php',
        // '*some/package/*',
    ],

    /*
     * Lists Composer package names that bypass the dependency, version, and root
     * project name checks when Publisher reads translation manifests.
     */

    'force' => [
        // 'some/package',
    ],
];
