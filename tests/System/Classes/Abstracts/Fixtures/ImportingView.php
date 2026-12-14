<?php declare(strict_types=1);

namespace PHP_SF\Tests\System\Classes\Abstracts\Fixtures;

use PHP_SF\System\Classes\Abstracts\AbstractView;

final class ImportingView extends AbstractView
{
    public function show(): void {}

    public function importForTest(string $view, bool $htmlClassTagEnabled = true): void
    {
        $this->import($view, [], $htmlClassTagEnabled);
    }
}
