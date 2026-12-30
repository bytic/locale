<?php

namespace Nip\Locale;

use Locale as PhpLocale;
use Nip\Locale\Traits\HasSupportedTrait;
use Symfony\Component\Intl\Countries;
use Symfony\Component\Intl\Languages;
use Symfony\Component\Intl\Locales;
use Symfony\Contracts\Translation\LocaleAwareInterface;

/**
 * Class Locale
 * @package Nip\Locale
 */
class Locale implements LocaleAwareInterface
{
    use HasSupportedTrait;

    protected $data = [];

    protected $default = 'en_US';

    protected $current;


    /**
     * @return string
     */
    protected function getDataFolder()
    {
        return dirname(dirname(__FILE__)) . '/data/';
    }

    /**
     * @param string[] $path
     * @param bool $locale
     * @return bool|mixed
     */
    public function getOption($path = [], $locale = false)
    {
        $data = $this->getData($locale);
        $value = $data;
        $pathFlat = '';
        foreach ($path as $key) {
            $pathFlat .= $key;
            if (isset($value[$key])) {
                $value = $value[$key];
            } else {
                trigger_error("invalid path [{$pathFlat}] for " . __CLASS__ . "->" . __METHOD__, E_USER_WARNING);
                return false;
            }
        }

        return $value;
    }

    /**
     * @param bool $locale
     * @return mixed
     */
    public function getData($locale = false)
    {
        $locale = $locale ? $locale : $this->getCurrent();
        if (!isset($this->data[$locale])) {
            $data = $this->getDataFromFile($locale);
            $this->data[$locale] = $data;
        }

        return $this->data[$locale];
    }

    public function getCurrent()
    {
        if (!$this->current) {
            $this->initCurrent();
        }

        return $this->current;
    }

    /**
     * @param string $locale
     */
    public function setCurrent($locale)
    {
        if ($this->isSupported($locale)) {
            $this->current = $locale;
        } else {
            $this->current = $this->default;
        }
    }

    public function initCurrent()
    {
        $locale = $this->getFromINI();
        if ($this->isSupported($locale)) {
            $this->setCurrent($locale);
        } else {
            $this->setCurrent($this->default);
        }
    }

    /**
     * @return string
     */
    public function getFromINI()
    {
        if (class_exists('Locale', false)) {
            return PhpLocale::getDefault();
        }

        return setlocale(LC_TIME, 0);
    }

    /**
     * @param $name
     * @return bool
     */
    protected function hasDataFile($name)
    {
        return is_file($this->getDataFile($name));
    }

    /**
     * @param $name
     * @return string
     */
    protected function getDataFile($name)
    {
        return $this->getDataFolder() . $name . '.php';
    }

    /**
     * @param $name
     * @param array $data
     * @return array
     */
    protected function getDataFromFile($name, $data = [])
    {
        $file = $this->getDataFile($name);

        if (is_file($file)) {
            include $file;
            if (isset($_import)) {
                $data = $this->getDataFromFile($_import);
            }
            if (isset($_data)) {
                $data = array_replace_recursive($data, $_data);
            }
        } else {
            trigger_error("no locale data file at [{$file}]", E_USER_NOTICE);
        }

        return $data;
    }

    /**
     * Same as getCurrent(), for Symfony code that works with locale-aware services.
     */
    public function getLocale(): string
    {
        return $this->getCurrent();
    }

    /**
     * Same as setCurrent(): a locale without a data file sets the default one.
     *
     * @param string $locale
     */
    public function setLocale($locale)
    {
        $this->setCurrent($locale);
    }

    /**
     * Name of a locale, such as "Romanian (Romania)" for ro_RO.
     *
     * @param string|null $locale The current locale when empty
     * @param string|null $displayLocale Language of the result. The current locale when empty
     * @return string The code itself when it has no name
     */
    public function getName($locale = null, $displayLocale = null)
    {
        $locale = $locale ?: $this->getCurrent();

        return Locales::exists($locale) ? Locales::getName($locale, $displayLocale ?: $this->getCurrent()) : $locale;
    }

    /**
     * Name of a language, such as "Romanian" for ro.
     *
     * @param string $language
     * @param string|null $displayLocale Language of the result. The current locale when empty
     * @return string The code itself when it has no name
     */
    public function getLanguageName($language, $displayLocale = null)
    {
        return Languages::exists($language)
            ? Languages::getName($language, $displayLocale ?: $this->getCurrent())
            : $language;
    }

    /**
     * Name of a country, such as "Romania" for RO.
     *
     * @param string $country ISO 3166-1 alpha-2 code
     * @param string|null $displayLocale Language of the result. The current locale when empty
     * @return string The code itself when it has no name
     */
    public function getCountryName($country, $displayLocale = null)
    {
        $country = strtoupper($country);

        return Countries::exists($country)
            ? Countries::getName($country, $displayLocale ?: $this->getCurrent())
            : $country;
    }
}
