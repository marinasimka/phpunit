<?php

namespace App;

/**
 * Класс для фильтрации текста.
 */
class TextFilter
{
    /**
     * Заменяет плохие слова в тексте на символы '*'.
     */
    public static function filterBadWords(string $text, array $badWordsList): string
    {
        if (empty($badWordsList) || empty(trim($text))) {
            return $text;
        }

        $escapedBadWords = array_map('preg_quote', $badWordsList);
        $pattern = '/\b(' . implode('|', $escapedBadWords) . ')\b/iu';

        $result = preg_replace_callback($pattern, function ($matches) {
            return str_repeat('*', mb_strlen($matches[0]));
        }, $text);

        return $result ?? $text;
    }

    /**
     * Скрывает email-адреса в тексте.
     * Пример: "user@example.com" -> "u***@example.com"
     */
    public static function censorEmail(string $text): string
    {
        if (empty(trim($text))) {
            return $text;
        }

        $pattern = '/\b([a-zA-Z0-9._%+-]+)@([a-zA-Z0-9.-]+\.[a-zA-Z]{2,})\b/';

        $result = preg_replace_callback($pattern, function ($matches) {
            $localPart = $matches[1];
            $domain = $matches[2];

            if (mb_strlen($localPart) <= 1) {
                $censoredLocal = $localPart . '***';
            } else {
                $firstChar = mb_substr($localPart, 0, 1);
                $restCensored = str_repeat('*', mb_strlen($localPart) - 1);
                $censoredLocal = $firstChar . $restCensored;
            }

            return $censoredLocal . '@' . $domain;
        }, $text);

        return $result ?? $text;
    }
}