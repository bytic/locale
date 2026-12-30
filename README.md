# LibTIC Locale

[![Latest Version on Packagist](https://img.shields.io/packagist/v/bytic/locale.svg?style=flat-square)](https://packagist.org/packages/bytic/locale)
[![Latest Stable Version](https://poser.pugx.org/bytic/locale/v/stable)](https://packagist.org/packages/bytic/locale)
[![Latest Unstable Version](https://poser.pugx.org/bytic/locale/v/unstable)](https://packagist.org/packages/bytic/locale)

[![Software License](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](LICENSE)
[![Build Status](https://img.shields.io/travis/ByTIC/locale/master.svg?style=flat-square)](https://travis-ci.org/ByTIC/locale)
[![SensioLabsInsight](https://img.shields.io/sensiolabs/i/8a01a999-e914-4ab8-946c-df33f1c02675.svg?style=flat-square)](https://insight.sensiolabs.com/projects/8a01a999-e914-4ab8-946c-df33f1c02675)
[![Quality Score](https://img.shields.io/scrutinizer/g/bytic/locale.svg?style=flat-square)](https://scrutinizer-ci.com/g/bytic/locale)
[![StyleCI](https://styleci.io/repos/58126876/shield?branch=master)](https://styleci.io/repos/58126876)
[![Total Downloads](https://img.shields.io/packagist/dt/bytic/locale.svg?style=flat-square)](https://packagist.org/packages/bytic/locale)


Date formats and names of locales, languages and countries.

```php
$locale = Nip\locale();

$locale->getOption(['time', 'dateFormat']);  // 'd/m/Y' for ro
$locale->getName('ro_RO', 'en');             // Romanian (Romania)
$locale->getLanguageName('ro');              // română, in the current locale
$locale->getCountryName('RO', 'en');         // Romania
```

The names come from Symfony Intl. The date formats come from the files in `data`.

`Nip\Locale\Locale` implements Symfony's `LocaleAwareInterface`. `setLocale()` works like `setCurrent()`: a locale
without a data file sets the default one, `en_US`.
