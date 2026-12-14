# Pilloway EU checkout phone

The country picker offers the current EU delivery markets and Ukraine. Customers can also enter an international number from another country in the same field. WordPress loads only the currently selected country SVG.

- Most country SVGs are from [flag-icons 7.5.0](https://github.com/lipis/flag-icons/tree/v7.5.0/flags/4x3), under the MIT license in `flags/LICENSE`.
- Spain and Moldova use the small 4:3 versions from [Flagpack Core 2.1.0](https://github.com/Yummygum/flagpack-core/tree/v2.1.0/svg/s), under the MIT license in `flags/LICENSE-flagpack`. The SVGs have been optimized with SVGO 3.3.2.
- Server-side parsing uses [libphonenumber-for-php-lite 9.0.45](https://github.com/giggsey/libphonenumber-for-php-lite/tree/093bd3abc78366194eef57e89d493e43708ac76e). The upstream parsing and full telephone metadata are bundled under `vendor/libphonenumber` with the Apache 2.0 license. The unused short-code API and its metadata are omitted. The storefront PHP runtime requires PHP 8.1+ and mbstring.
