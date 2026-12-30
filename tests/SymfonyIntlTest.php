<?php

namespace Nip\Locale\Tests;

use Nip\Container\Container;
use Nip\Locale\Locale;
use Nip\Locale\LocaleServiceProvider;
use Symfony\Contracts\Translation\LocaleAwareInterface;

/**
 * Class SymfonyIntlTest
 * @package Nip\Locale\Tests
 */
class SymfonyIntlTest extends AbstractTest
{
    public function test_names()
    {
        $locale = new Locale();
        $locale->setCurrent('ro');

        self::assertSame('Romanian (Romania)', $locale->getName('ro_RO', 'en'));
        self::assertSame('Romanian', $locale->getLanguageName('ro', 'en'));
        self::assertSame('română', $locale->getLanguageName('ro'));
        self::assertSame('Romania', $locale->getCountryName('ro', 'en'));
        self::assertSame('Germania', $locale->getCountryName('DE'));
        self::assertSame('română', $locale->getName());
    }

    public function test_unknown_codes_are_returned()
    {
        $locale = new Locale();

        self::assertSame('xx_YY', $locale->getName('xx_YY'));
        self::assertSame('xx', $locale->getLanguageName('xx'));
        self::assertSame('ZZ', $locale->getCountryName('ZZ'));
    }

    public function test_locale_aware()
    {
        $locale = new Locale();
        self::assertInstanceOf(LocaleAwareInterface::class, $locale);

        $locale->setLocale('ro_RO');
        self::assertSame('ro_RO', $locale->getLocale());
        self::assertSame('ro_RO', $locale->getCurrent());

        $locale->setLocale('fr');
        self::assertSame('en_US', $locale->getLocale());
    }

    public function test_data_is_merged_with_the_base()
    {
        $time = (new Locale())->getData('ro_RO')['time'];

        self::assertSame('d/m/Y', $time['dateFormat']);
        self::assertSame('%d %b %Y', $time['dateStringFormatShort']);
    }

    public function test_service_provider()
    {
        $provider = new LocaleServiceProvider();
        $provider->setContainer(new Container());
        $provider->register();

        $locale = $provider->getContainer()->get('locale');
        self::assertInstanceOf(Locale::class, $locale);
        self::assertSame($locale, $provider->getContainer()->get('locale'));
    }
}
