<?php declare(strict_types=1);

namespace PHP_SF\Tests\Templates\Components;

use DOMDocument;
use PHP_SF\Templates\Components\pagination;
use PHPUnit\Framework\TestCase;

final class PaginationTest extends TestCase
{
    public function testCurrentPageIsRenderedAsBefore(): void
    {
        $actual = $this->render(static fn () => (new pagination(['pages' => ['current' => 4]]))->show());

        $this->assertStringContainsString('<span>4</span>', $actual);
    }

    public function testOnclickFunctionIsEscaped(): void
    {
        $actual = $this->render(static fn () => (new pagination([
            'pages' => self::pages(),
            'onclickFunction' => "goTo'; alert(1); //",
        ]))->show());

        $this->assertStringContainsString('onclick="goTo&#039;; alert(1); //(1)"', $actual);
    }

    public function testPageValueIsEscaped(): void
    {
        $actual = $this->render(static fn () => (new pagination([
            'pages' => ['current' => '4"><script>alert(1)</script>'],
        ]))->show());

        $this->assertStringContainsString('<span>4&quot;&gt;&lt;script&gt;alert(1)&lt;/script&gt;</span>', $actual);
        $this->assertStringNotContainsString('<script>alert(1)</script>', $actual);
    }

    public function testOnclickRoundTripsThroughAParser(): void
    {
        $actual = $this->render(static fn () => (new pagination([
            'pages' => self::pages(),
            'onclickFunction' => 'goTo',
        ]))->show());

        $this->assertSame('goTo(1)', $this->parsedOnclick($actual));
    }

    public function testQuotedOnclickFunctionRoundTripsThroughAParser(): void
    {
        $actual = $this->render(static fn () => (new pagination([
            'pages' => self::pages(),
            'onclickFunction' => "window['go']",
        ]))->show());

        $this->assertSame("window['go'](1)", $this->parsedOnclick($actual));
    }

    public static function pages(): array
    {
        return [
            'first' => 1,
            'page2left' => 2,
            'page1left' => 3,
            'current' => 4,
            'page1right' => 5,
            'page2right' => 6,
            'last' => 7,
        ];
    }

    private function render(callable $callback): string
    {
        ob_start();
        $callback();

        return ob_get_clean();
    }

    private function parsedOnclick(string $html): string
    {
        $document = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML('<div>' . $html . '</div>');
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return $document->getElementsByTagName('li')->item(0)->getAttribute('onclick');
    }
}
