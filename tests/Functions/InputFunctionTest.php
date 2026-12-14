<?php declare(strict_types=1);

namespace PHP_SF\Tests\Functions;

use DOMDocument;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class InputFunctionTest extends TestCase
{
    public function testId(): void
    {
        $actual = input('input_name', id: 'number');
        $expected = "<input type='text' required id='number' name='input_name' minlength='1' maxlength='255'>";

        $this->assertEquals($expected, $actual);

        $actual = input('input_name');
        $expected = "<input type='text' required id='input_name' name='input_name' minlength='1' maxlength='255'>";

        $this->assertEquals($expected, $actual);
    }

    public function testRequired(): void
    {
        $actual = input('input_name');
        $expected = "<input type='text' required id='input_name' name='input_name' minlength='1' maxlength='255'>";

        $this->assertEquals($expected, $actual);

        $actual = input('input_name', [1, 255], 'text', false);
        $expected = "<input type='text' id='input_name' name='input_name' minlength='1' maxlength='255'>";

        $this->assertEquals($expected, $actual);
    }

    public function testPlaceholder(): void
    {
        $actual = input('input_name', placeholder: 'Default placeholder text');
        $expected = "<input type='text' required id='input_name' name='input_name' placeholder='Default placeholder text' minlength='1' maxlength='255'>";

        $this->assertEquals($expected, $actual);
    }

    public function testDefaultValue(): void
    {
        $actual = input('input_name', [1, 255], 'text', true, [], 'default_value');
        $expected = "<input type='text' required id='input_name' name='input_name' value='default_value' minlength='1' maxlength='255'>";
        $this->assertEquals($expected, $actual);
    }

    // region Name
    #[DataProvider('nameProvider')]
    public function testName(string $name, string $expected): void
    {
        $actual = input($name);

        $this->assertStringContainsString($expected, $actual);
    }

    // endregion

    // region Length
    /**
     * Test if length is an array of two integers.
     */
    #[DataProvider('lengthProvider')]
    public function testLengthIsArrayOfTwoIntegers(array $length, string $expected): void
    {
        $this->expectException($expected);
        input('name', $length);
    }

    // endregion

    // region Type
    public function testTypeIsText(): void
    {
        $actual = input('input_name');
        $expected = "<input type='text' required id='input_name' name='input_name' minlength='1' maxlength='255'>";

        $this->assertEquals($expected, $actual);
    }

    public function testTypeIsNumber(): void
    {
        $actual = input('input_name', [1, 255], 'number', true, [], null, null, 1);
        $expected = "<input type='number' required id='input_name' name='input_name' step='1' minlength='1' maxlength='255'>";

        $this->assertEquals($expected, $actual);

        // Test with step as integer
        $actual = input('input_name', [1, 255], 'number', true, [], null, null, 2);
        $expected = "<input type='number' required id='input_name' name='input_name' step='2' minlength='1' maxlength='255'>";
        $this->assertEquals($expected, $actual);

        // Test with step as float
        $actual = input('input_name', [1, 255], 'number', true, [], null, null, 0.5);
        $expected = "<input type='number' required id='input_name' name='input_name' step='0.5' minlength='1' maxlength='255'>";
        $this->assertEquals($expected, $actual);

        // Test step must be set
        $this->expectException(InvalidArgumentException::class);
        input('input_name', [1, 255], 'number');
    }

    public function testTypeIsPassword(): void
    {
        $actual = input('input_name', [1, 255], 'password');
        $expected = "<input type='password' required id='input_name' name='input_name' minlength='1' maxlength='255'>";

        $this->assertEquals($expected, $actual);
    }

    // endregion

    // region minMax
    #[DataProvider('minMaxProvider')]
    public function testMinMax(array $minMax, string $expected): void
    {
        $actual = input('input_name', [1, 255], 'number', true, $minMax, step: 1);
        $this->assertStringContainsString($expected, $actual);
    }

    /**
     * Test if minMax is an array of two integers.
     */
    #[DataProvider('invalidMinMaxProvider')]
    public function testInvalidMinMax(array $minMax, string $expected): void
    {
        $this->expectException($expected);
        input('input_name', [1, 255], 'number', true, $minMax, step: 1);
    }

    // endregion

    // region Classes
    public function testClasses(): void
    {
        // Valid values
        $actual = input('input_name', classes: ['class1', 'class2']);
        $expected = "<input type='text' required id='input_name' name='input_name' minlength='1' maxlength='255' class='class1 class2'>";
        $this->assertEquals($expected, $actual);

        // Test not unique values
        $this->expectException(InvalidArgumentException::class);
        input('input_name', classes: ['class1', 'class1']);
    }

    public function testClassesInvalidValues(): void
    {
        // Invalid values
        $this->expectException(InvalidArgumentException::class);
        input('input_name', classes: ['class1', 1]);
    }

    // endregion

    // region Styles
    public function testStyles(): void
    {
        // Valid values
        $actual = input('input_name', styles: ['color' => 'red', 'background-color' => 'blue']);
        $expected = "<input type='text' required id='input_name' name='input_name' minlength='1' maxlength='255' style='color: red; background-color: blue;'>";
        $this->assertEquals($expected, $actual);
    }

    public function testStylesInvalidKey(): void
    {
        $this->expectException(InvalidArgumentException::class);
        input('input_name', styles: ['color' => 'red', 1 => 'blue']);
    }

    public function testStylesInvalidValue(): void
    {
        $this->expectException(InvalidArgumentException::class);
        input('input_name', styles: ['color' => 'red', 'background-color' => 1]);
    }

    // endregion

    // region Custom Attributes
    public function testCustomAttributes(): void
    {
        // Valid values
        $actual = input('input_name', customAttributes: ['data-attr' => 'value', 'data-attr2' => 'value2']);
        $expected = "<input type='text' required id='input_name' name='input_name' minlength='1' maxlength='255' data-attr='value' data-attr2='value2'>";
        $this->assertEquals($expected, $actual);
    }

    public function testCustomAttributesInvalidKey(): void
    {
        $this->expectException(InvalidArgumentException::class);
        input('input_name', customAttributes: ['data-attr' => 'value', 1 => 'value2']);
    }

    public function testCustomAttributesInvalidValue(): void
    {
        $this->expectException(InvalidArgumentException::class);
        input('input_name', customAttributes: ['data-attr' => 'value', 'data-attr2' => 1]);
    }

    // region Escaping
    public function testDefaultValueWithApostropheIsEscaped(): void
    {
        $actual = input('name', defaultValue: "Captain's Chair");
        $expected = "<input type='text' required id='name' name='name' value='Captain&#039;s Chair' minlength='1' maxlength='255'>";

        $this->assertEquals($expected, $actual);
    }

    public function testDefaultValueRoundTripsThroughAParser(): void
    {
        $value = "Captain's Chair \"<>&";

        $this->assertSame($value, $this->parsedAttribute(input('name', defaultValue: $value), 'value'));
    }

    #[DataProvider('specialCharacterProvider')]
    public function testDefaultValueEscapesSpecialCharacters(string $value, string $escaped): void
    {
        $this->assertStringContainsString("value='$escaped'", input('name', defaultValue: $value));
    }

    #[DataProvider('specialCharacterProvider')]
    public function testFormValueFallbackEscapesSpecialCharacters(string $value, string $escaped): void
    {
        $GLOBALS['form_data']['name'] = $value;

        $this->assertStringContainsString("value='$escaped'", input('name'));
    }

    #[DataProvider('specialCharacterProvider')]
    public function testPlaceholderEscapesSpecialCharacters(string $value, string $escaped): void
    {
        $this->assertStringContainsString("placeholder='$escaped'", input('name', placeholder: $value));
    }

    public function testIdAndNameAreEscaped(): void
    {
        $actual = input("na'me", id: "i'd");

        $this->assertStringContainsString("id='i&#039;d'", $actual);
        $this->assertStringContainsString("name='na&#039;me'", $actual);
    }

    public function testIdFallsBackToTheEscapedName(): void
    {
        $this->assertStringContainsString("id='na&#039;me'", input("na'me"));
    }

    public function testTypeIsEscaped(): void
    {
        $actual = input('name', type: "text' onload='alert(1)");

        $this->assertStringContainsString("type='text&#039; onload=&#039;alert(1)'", $actual);
    }

    public function testCustomAttributesAreEscaped(): void
    {
        $actual = input('name', customAttributes: ['data-original' => "Captain's Chair"]);

        $this->assertStringContainsString("data-original='Captain&#039;s Chair'", $actual);
    }

    public function testClassesAreEscaped(): void
    {
        $this->assertStringContainsString("class='form&#039;control'", input('name', classes: ["form'control"]));
    }

    public function testStylesAreEscaped(): void
    {
        $this->assertStringContainsString("style='color: red&#039;;'", input('name', styles: ['color' => "red'"]));
    }

    public function testNumericDefaultValueIsRenderedAsBefore(): void
    {
        $actual = input('name', [1, 255], 'number', true, [], 5, step: 1);

        $this->assertStringContainsString("value='5'", $actual);
    }

    public function testFormValueLookupUsesTheRawName(): void
    {
        $GLOBALS['form_data'] = ["na'me" => 'submitted'];

        $this->assertStringContainsString("value='submitted'", input("na'me"));
    }

    // endregion

    public static function nameProvider(): array
    {
        return [
            ['first_name', "<input type='text' required id='first_name' name='first_name' minlength='1' maxlength='255'>"],
            ['last_name', "<input type='text' required id='last_name' name='last_name' minlength='1' maxlength='255'>"],
            ['email', "<input type='text' required id='email' name='email' minlength='1' maxlength='255'>"],
        ];
    }

    public static function lengthProvider(): array
    {
        return [
            [[1, 'a'], InvalidArgumentException::class],
            [['a', 'b'], InvalidArgumentException::class],
            [[1], InvalidArgumentException::class],
            [[], InvalidArgumentException::class],
        ];
    }

    public static function minMaxProvider(): array
    {
        return [
            [[1, 10], "min='1' max='10'"],
            [[2, 20], "min='2' max='20'"],
        ];
    }

    public static function invalidMinMaxProvider(): array
    {
        return [
            [[1, 'a'], InvalidArgumentException::class],
            [['a', 'b'], InvalidArgumentException::class],
            [[1], InvalidArgumentException::class],
        ];
    }

    public static function specialCharacterProvider(): array
    {
        return [
            'apostrophe' => ["Captain's Chair", 'Captain&#039;s Chair'],
            'double quote' => ['say "hi"', 'say &quot;hi&quot;'],
            'angle brackets' => ['<script>alert(1)</script>', '&lt;script&gt;alert(1)&lt;/script&gt;'],
            'ampersand' => ['a & b', 'a &amp; b'],
            'attribute breakout' => ["' onload='alert(1)", '&#039; onload=&#039;alert(1)'],
        ];
    }

    // endregion

    protected function tearDown(): void
    {
        unset($GLOBALS['form_data']);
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
