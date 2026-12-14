<?php declare(strict_types=1);

namespace PHP_SF\Tests\System\Core\Fixtures;

use PHP_SF\System\Classes\Abstracts\AbstractView;

final class MarkupView extends AbstractView
{
    public function show(): void
    {
        echo '<b>view & content</b>';
    }
}
