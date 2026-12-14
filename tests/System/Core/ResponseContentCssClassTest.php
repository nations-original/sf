<?php declare(strict_types=1);

namespace PHP_SF\Tests\System\Core;

use PHP_SF\System\Core\Response;
use PHP_SF\System\Kernel;
use PHP_SF\System\Router;
use PHP_SF\Tests\System\Core\Fixtures\EmptyView;
use PHP_SF\Tests\System\Core\Fixtures\MarkupView;
use PHPUnit\Framework\TestCase;

final class ResponseContentCssClassTest extends TestCase
{
    private string $headerClassName;

    private string $footerClassName;
    private ?object $currentRoute = null;


    public function testContentCssClassIsEscaped(): void
    {
        $response = new Response(renderedContent: '<p>raw &amp; html</p>', contentCssClass: 'a"b\'<>', useLayout: true);
        $response->captureContent();

        $this->assertSame('<div class="a&quot;b&#039;&lt;&gt;"><p>raw &amp; html</p></div>', $response->getContent());
    }

    public function testRenderedContentIsNotEscaped(): void
    {
        $response = new Response(renderedContent: '<p>a & b</p>', contentCssClass: 'wrap', useLayout: true);
        $response->captureContent();

        $this->assertSame('<div class="wrap"><p>a & b</p></div>', $response->getContent());
    }

    public function testNullContentCssClassRendersAnEmptyClass(): void
    {
        $response = new Response(renderedContent: '<p>x</p>', useLayout: true);
        $response->captureContent();

        $this->assertSame('<div class=""><p>x</p></div>', $response->getContent());
    }

    public function testViewWrapperUsesTheShortClassNameAndKeepsViewMarkup(): void
    {
        $response = new Response(view: new MarkupView(), useLayout: false);
        $response->captureContent();

        $this->assertSame('<div class="MarkupView"><b>view & content</b></div>', $response->getContent());
    }

    public function testRenderedContentWithoutLayoutIsPassedThrough(): void
    {
        $response = new Response(renderedContent: '<p>x</p>', contentCssClass: 'a"b', useLayout: false);
        $response->captureContent();

        $this->assertSame('<p>x</p>', $response->getContent());
    }

    protected function setUp(): void
    {
        $this->headerClassName = Kernel::getHeaderTemplateClassName();
        $this->footerClassName = Kernel::getFooterTemplateClassName();
        $this->currentRoute = Router::$currentRoute;

        Kernel::setHeaderTemplateClassName(EmptyView::class);
        Kernel::setFooterTemplateClassName(EmptyView::class);
        Router::$currentRoute = null;
    }

    protected function tearDown(): void
    {
        Kernel::setHeaderTemplateClassName($this->headerClassName);
        Kernel::setFooterTemplateClassName($this->footerClassName);
        Router::$currentRoute = $this->currentRoute;
    }
}
