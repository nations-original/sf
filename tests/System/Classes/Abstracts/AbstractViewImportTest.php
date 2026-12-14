<?php declare(strict_types=1);

namespace PHP_SF\Tests\System\Classes\Abstracts;

use PHP_SF\System\Core\TemplateEngineRegistry;
use PHP_SF\Tests\System\Classes\Abstracts\Fixtures\ImportingView;
use PHP_SF\Tests\System\Core\Fixtures\StubTemplateEngine;
use PHPUnit\Framework\TestCase;

final class AbstractViewImportTest extends TestCase
{
    public function testEngineWrapperClassIsEscaped(): void
    {
        TemplateEngineRegistry::add(new StubTemplateEngine('.twig'));

        $expected = '<div class="a&quot;b&#039;&lt;&gt;">rendered: pages/a"b\'<>.twig</div>';

        $this->assertSame($expected, $this->render(static fn () => (new ImportingView())->importForTest('pages/a"b\'<>.twig')));
    }

    public function testEngineOutputIsNotEscaped(): void
    {
        TemplateEngineRegistry::add(new StubTemplateEngine('.twig'));

        $actual = $this->render(static fn () => (new ImportingView())->importForTest('pages/a"b.twig'));

        $this->assertStringContainsString('rendered: pages/a"b.twig', $actual);
    }

    public function testWrapperCanBeDisabled(): void
    {
        TemplateEngineRegistry::add(new StubTemplateEngine('.twig'));

        $actual = $this->render(static fn () => (new ImportingView())->importForTest('pages/home.twig', false));

        $this->assertSame('rendered: pages/home.twig', $actual);
    }

    protected function setUp(): void
    {
        TemplateEngineRegistry::reset();
    }

    protected function tearDown(): void
    {
        TemplateEngineRegistry::reset();
    }

    private function render(callable $callback): string
    {
        ob_start();
        $callback();

        return ob_get_clean();
    }
}
