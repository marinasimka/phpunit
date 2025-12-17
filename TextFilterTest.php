<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\TextFilter;

class TextFilterTest extends TestCase
{
    public function testFilterBadWords(): void
    {
        $text = 'Это плохое слово и другое плохое слово.';
        $badWords = ['плохое'];
        $expected = 'Это ****** слово и другое ****** слово.';
        $result = TextFilter::filterBadWords($text, $badWords);
        $this->assertEquals($expected, $result);
    }

    public function testFilterBadWordsEmptyList(): void
    {
        $text = 'Этот текст остается неизменным.';
        $badWords = [];
        $expected = 'Этот текст остается неизменным.';
        $result = TextFilter::filterBadWords($text, $badWords);
        $this->assertEquals($expected, $result);
    }

    public function testFilterBadWordsNoBadWords(): void
    {
        $text = 'Это совершенно нормальный текст.';
        $badWords = ['глупость', 'брань'];
        $expected = 'Это совершенно нормальный текст.';
        $result = TextFilter::filterBadWords($text, $badWords);
        $this->assertEquals($expected, $result);
    }

    public function testCensorEmail(): void
    {
        $text = 'Мой email: test@example.com';
        $expected = 'Мой email: t***@example.com';
        $result = TextFilter::censorEmail($text);
        $this->assertEquals($expected, $result);
    }

    public function testCensorEmailMultiple(): void
    {
        $text = 'Контакты: admin@site.ru и support@company.com';
        $expected = 'Контакты: a****@site.ru и s******@company.com';
        $result = TextFilter::censorEmail($text);
        $this->assertEquals($expected, $result);
    }

    public function testCensorEmailNoEmail(): void
    {
        $text = 'Это просто текст без контактов.';
        $expected = 'Это просто текст без контактов.';
        $result = TextFilter::censorEmail($text);
        $this->assertEquals($expected, $result);
    }
}