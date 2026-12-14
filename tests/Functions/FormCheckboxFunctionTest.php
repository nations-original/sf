<?php declare(strict_types=1);

namespace PHP_SF\Tests\Functions;

use DOMDocument;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class FormCheckboxFunctionTest extends TestCase
{
    public function testPlainRenderingIsUnchanged(): void
    {
        $expected = '<input type="checkbox" required id="confirm" name="confirm" >';

        $this->assertSame($expected, $this->render(static fn () => formCheckbox('confirm')));
    }

    public function testAttributesAreEscaped(): void
    {
        $expected = '<input type="checkbox" id="i&#039;d" name="na&#039;me" checked class="form&#039;check" '
            . 'style="color: red&#039;; " data-x="v&#039;w">';

        $actual = $this->render(static fn () => formCheckbox(
            "na'me",
            false,
            true,
            ["form'check"],
            ['color' => "red'"],
            "i'd",
            ['data-x' => "v'w"],
        ));

        $this->assertSame($expected, $actual);
    }

    #[DataProvider('specialCharacterProvider')]
    public function testNameEscapesSpecialCharacters(string $value, string $escaped): void
    {
        $actual = $this->render(static fn () => formCheckbox($value));

        $this->assertStringContainsString('name="' . $escaped . '"', $actual);
        $this->assertStringContainsString('id="' . $escaped . '"', $actual);
    }

    public function testIntegerIdIsRenderedAsBefore(): void
    {
        $actual = $this->render(static fn () => formCheckbox('confirm', id: 7));

        $this->assertStringContainsString('id="7"', $actual);
    }

    public function testCustomAttributesAreEscaped(): void
    {
        $actual = $this->render(static fn () => formCheckbox('confirm', customAttributes: ['data-original' => "Captain's Chair"]));

        $this->assertStringContainsString('data-original="Captain&#039;s Chair"', $actual);
    }

    public function testNameRoundTripsThroughAParser(): void
    {
        $name = "na'me \"<>&";
        $html = $this->render(static fn () => formCheckbox($name));

        $this->assertSame($name, $this->parsedAttribute($html, 'name'));
    }

    public function testFormValueOnStillChecksTheBox(): void
    {
        $GLOBALS['form_data'] = ["na'me" => 'on'];

        $actual = $this->render(static fn () => formCheckbox("na'me"));

        $this->assertStringContainsString(' checked ', $actual);
    }

    public function testExplicitlyUncheckedBoxIsNotChecked(): void
    {
        $GLOBALS['form_data']['confirm'] = 'on';

        $actual = $this->render(static fn () => formCheckbox('confirm', checked: false));

        $this->assertStringNotContainsString('checked', $actual);
    }

    public static function specialCharacterProvider(): array
    {
        return [
            'apostrophe' => ["na'me", 'na&#039;me'],
            'double quote' => ['na"me', 'na&quot;me'],
            'angle brackets' => ['<name>', '&lt;name&gt;'],
            'ampersand' => ['a & b', 'a &amp; b'],
            'attribute breakout' => ['" onload="alert(1)', '&quot; onload=&quot;alert(1)'],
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

    private function parsedAttribute(string $html, string $attribute): string
    {
        $document = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML('<form>' . $html . '</form>');
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return $document->getElementsByTagName('input')->item(0)->getAttribute($attribute);
    }
}
