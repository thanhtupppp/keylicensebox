<?php
declare(strict_types = 1);

namespace Gettext;

/**
 * Minimal translator wrapper for loading .mo translations and registering __().
 */
final class Translator
{
    private static $instance;
    private $translations;

    public function loadTranslations(Translations $translations): self
    {
        $this->translations = $translations;

        return $this;
    }

    public function register(): void
    {
        self::$instance = $this;
    }

    public static function translate(string $message): string
    {
        if (!self::$instance instanceof self) {
            return $message;
        }

        return self::$instance->gettext($message);
    }

    public function gettext(string $message): string
    {
        if (!$this->translations instanceof Translations) {
            return $message;
        }

        $translation = $this->translations->find(null, $message);
        if ($translation && $translation->isTranslated()) {
            return (string) $translation->getTranslation();
        }

        return $message;
    }
}
