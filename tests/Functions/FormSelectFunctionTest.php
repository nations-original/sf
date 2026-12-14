<?php declare(strict_types=1);

namespace PHP_SF\Tests\Functions;

use DOMDocument;
use DOMElement;
use InvalidArgumentException;
use PHP_SF\Tests\Functions\Fixtures\SelectOption;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class FormSelectFunctionTest extends TestCase
{
    public function testOptionValueAndLabelAreEscaped(): void
    {
        $actual = $this->render(static fn () => formSelect('gender', [new SelectOption('a"b', "Captain's Chair")], 'getValue', 'getLabel'));

        $this->assertStringContainsString('<option value="a&quot;b" >Captain&#039;s Chair</option>', $actual);
    }

    public function testOptionRoundTripsThroughAParser(): void
    {
        $value = 'a"b\'<>&';
        $label = "Captain's Chair \"<>&";
        $html = $this->render(static fn () => formSelect('gender', [new SelectOption($value, $label)], 'getValue', 'getLabel'));
        $option = $this->parsedOption($html);

        $this->assertSame($value, $option->getAttribute('value'));
        $this->assertSame($label, $option->nodeValue);
    }

    public function testCallableLabelIsEscaped(): void
    {
        $actual = $this->render(static fn () => formSelect(
            'gender',
            [new SelectOption('1', "Captain's Chair")],
            'getValue',
            static fn (SelectOption $option): string => $option->getLabel(),
        ));

        $this->assertStringContainsString('>Captain&#039;s Chair</option>', $actual);
    }

    public function testIntegerOptionValueIsRenderedAndSelected(): void
    {
        $actual = $this->render(static fn () => formSelect('gender', [new SelectOption(7, 'Seven')], 'getValue', 'getLabel', defaultValue: 7));

        $this->assertStringContainsString('<option value="7" selected >Seven</option>', $actual);
    }

    public function testSelectedOptionMatchesTheRawValue(): void
    {
        $options = [new SelectOption('a"b', 'Quoted'), new SelectOption('plain', 'Plain')];

        $actual = $this->render(static fn () => formSelect('gender', $options, 'getValue', 'getLabel', defaultValue: 'a"b'));

        $this->assertStringContainsString('<option value="a&quot;b" selected >Quoted</option>', $actual);
        $this->assertStringContainsString('<option value="plain" >Plain</option>', $actual);
    }

    public function testInfoFieldIsEscaped(): void
    {
        $actual = $this->render(static fn () => formSelect(
            'gender',
            [new SelectOption('1', 'One')],
            'getValue',
            'getLabel',
            infoField: ['value' => "a'b", 'label' => 'Pick "one"'],
        ));

        $this->assertStringContainsString('<option selected disabled value="a&#039;b">Pick &quot;one&quot;</option>', $actual);
    }

    #[DataProvider('specialCharacterProvider')]
    public function testOnChangeEscapesSpecialCharacters(string $value, string $escaped): void
    {
        $actual = $this->render(static fn () => formSelect('gender', [new SelectOption('1', 'One')], 'getValue', 'getLabel', onChange: $value));

        $this->assertStringContainsString('onchange="' . $escaped . '"', $actual);
    }

    public function testAttributesAreEscaped(): void
    {
        $actual = $this->render(static fn () => formSelect(
            "na'me",
            [new SelectOption('1', 'One')],
            'getValue',
            'getLabel',
            id: "i'd",
            classes: ["form'select"],
            styles: ['color' => "red'"],
            customAttributes: ['data-x' => "v'w"],
        ));

        $this->assertStringContainsString('id="i&#039;d"', $actual);
        $this->assertStringContainsString('name="na&#039;me"', $actual);
        $this->assertStringContainsString('class="form&#039;select"', $actual);
        $this->assertStringContainsString('style="color: red&#039;; "', $actual);
        $this->assertStringContainsString('data-x="v&#039;w"', $actual);
    }

    public function testIdFallsBackToTheEscapedName(): void
    {
        $actual = $this->render(static fn () => formSelect("na'me", [new SelectOption('1', 'One')], 'getValue', 'getLabel'));

        $this->assertStringContainsString('id="na&#039;me"', $actual);
    }

    public function testInvalidValueFieldMessageKeepsTheRawName(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Invalid value field for 'na'me' select.");

        formSelect("na'me", [new SelectOption('1', 'One')], 'missingMethod', 'getLabel');
    }

    public static function specialCharacterProvider(): array
    {
        return [
            'apostrophe' => ["doIt('x')", 'doIt(&#039;x&#039;)'],
            'double quote' => ['doIt("x")', 'doIt(&quot;x&quot;)'],
            'angle brackets' => ['<script>alert(1)</script>', '&lt;script&gt;alert(1)&lt;/script&gt;'],
            'ampersand' => ['a && b', 'a &amp;&amp; b'],
            'attribute breakout' => ['" onload="alert(1)', '&quot; onload=&quot;alert(1)'],
        ];
    }

    private function render(callable $callback): string
    {
        ob_start();
        $callback();

        return ob_get_clean();
    }

    private function parsedOption(string $html): DOMElement
    {
        $document = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML('<form>' . $html . '</form>');
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return $document->getElementsByTagName('option')->item(0);
    }
}
