<?php declare(strict_types=1);

namespace PHP_SF\Tests\Functions;

use DOMDocument;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class FormTextareaFunctionTest extends TestCase
{
    public function testPlainRenderingIsUnchanged(): void
    {
        $expected = '<textarea required id="description" name="description" wrap="soft" minlength="1" maxlength="4096" ></textarea>';

        $this->assertSame($expected, $this->render(static fn () => formTextarea('description')));
    }

    public function testDefaultValueWithApostropheIsEscaped(): void
    {
        $expected = '<textarea required id="description" name="description" wrap="soft" minlength="1" maxlength="4096" >Captain&#039;s Chair</textarea>';

        $this->assertSame($expected, $this->render(static fn () => formTextarea('description', defaultValue: "Captain's Chair")));
    }

    public function testContentCannotBreakOutOfTheTextarea(): void
    {
        $actual = $this->render(static fn () => formTextarea('description', defaultValue: '</textarea><script>alert(1)</script>'));

        $this->assertStringContainsString('&lt;/textarea&gt;&lt;script&gt;alert(1)&lt;/script&gt;</textarea>', $actual);
        $this->assertStringNotContainsString('<script>', $actual);
    }

    public function testContentRoundTripsThroughAParser(): void
    {
        $value = "Captain's Chair \"<>&";
        $html = $this->render(static fn () => formTextarea('description', defaultValue: $value));

        $this->assertSame($value, $this->parsedContent($html));
    }

    #[DataProvider('specialCharacterProvider')]
    public function testDefaultValueEscapesSpecialCharacters(string $value, string $escaped): void
    {
        $actual = $this->render(static fn () => formTextarea('description', defaultValue: $value));

        $this->assertStringContainsString('>' . $escaped . '</textarea>', $actual);
    }

    #[DataProvider('specialCharacterProvider')]
    public function testFormValueFallbackEscapesSpecialCharacters(string $value, string $escaped): void
    {
        $GLOBALS['form_data']['description'] = $value;

        $actual = $this->render(static fn () => formTextarea('description'));

        $this->assertStringContainsString('>' . $escaped . '</textarea>', $actual);
    }

    #[DataProvider('specialCharacterProvider')]
    public function testPlaceholderEscapesSpecialCharacters(string $value, string $escaped): void
    {
        $actual = $this->render(static fn () => formTextarea('description', placeholder: $value));

        $this->assertStringContainsString('placeholder="' . $escaped . '"', $actual);
    }

    public function testAttributesAreEscaped(): void
    {
        $expected = '<textarea id="i&#039;d" name="description" rows="2" cols="40" wrap="hard" placeholder="p&#039;q" '
            . 'minlength="0" maxlength="4096" class="form-control" style="color: red&#039;; " data-x="v&#039;w" >a&#039;b</textarea>';

        $actual = $this->render(static fn () => formTextarea(
            'description',
            [0, 4096],
            2,
            '40',
            'hard',
            false,
            "a'b",
            "p'q",
            ['form-control'],
            ['color' => "red'"],
            "i'd",
            ['data-x' => "v'w"],
        ));

        $this->assertSame($expected, $actual);
    }

    public function testIdAndNameAreEscaped(): void
    {
        $actual = $this->render(static fn () => formTextarea("na'me", id: "i'd"));

        $this->assertStringContainsString('id="i&#039;d"', $actual);
        $this->assertStringContainsString('name="na&#039;me"', $actual);
    }

    public function testColsAreEscaped(): void
    {
        $actual = $this->render(static fn () => formTextarea('description', cols: '4"0'));

        $this->assertStringContainsString('cols="4&quot;0"', $actual);
    }

    public function testClassesAndStylesAreEscaped(): void
    {
        $actual = $this->render(static fn () => formTextarea('description', classes: ["form'control"], styles: ['color' => "red'"]));

        $this->assertStringContainsString('class="form&#039;control"', $actual);
        $this->assertStringContainsString('style="color: red&#039;; "', $actual);
    }

    public function testCustomAttributesAreEscaped(): void
    {
        $actual = $this->render(static fn () => formTextarea('description', customAttributes: ['data-original' => "Captain's Chair"]));

        $this->assertStringContainsString('data-original="Captain&#039;s Chair"', $actual);
    }

    public function testFormValueLookupUsesTheRawName(): void
    {
        $GLOBALS['form_data'] = ["na'me" => 'submitted'];

        $actual = $this->render(static fn () => formTextarea("na'me"));

        $this->assertStringContainsString('>submitted</textarea>', $actual);
    }

    public function testInvalidWrapMessageKeepsTheRawName(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Invalid wrap value for 'na'me' textarea.");

        formTextarea("na'me", wrap: 'invalid');
    }

    public static function specialCharacterProvider(): array
    {
        return [
            'apostrophe' => ["Captain's Chair", 'Captain&#039;s Chair'],
            'double quote' => ['say "hi"', 'say &quot;hi&quot;'],
            'angle brackets' => ['<b>bold</b>', '&lt;b&gt;bold&lt;/b&gt;'],
            'ampersand' => ['a & b', 'a &amp; b'],
            'closing tag' => ['</textarea><script>alert(1)</script>', '&lt;/textarea&gt;&lt;script&gt;alert(1)&lt;/script&gt;'],
        ];
    }

    protected function tearDown(): void
    {
        unset($GLOBALS['form_data']);
    }

    private function render(callable $callback): string
    {
        ob_start();
        $callback();

        return ob_get_clean();
    }

    private function parsedContent(string $html): string
    {
        $document = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML('<form>' . $html . '</form>');
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return $document->getElementsByTagName('textarea')->item(0)->nodeValue;
    }
}
