<?php

declare(strict_types=1);

namespace Tests\View;

use App\View\View;
use PHPUnit\Framework\TestCase;

final class ViewTest extends TestCase
{
    private string $dir;
    private View $view;

    protected function setUp(): void
    {
        $this->dir = sys_get_temp_dir() . '/view-test-' . bin2hex(random_bytes(4));
        mkdir($this->dir);
        file_put_contents("{$this->dir}/page.php", '<p><?= e($name) ?> / <?= $site ?></p>');
        file_put_contents("{$this->dir}/layout.php", '<main><?= $content ?></main>');

        $this->view = new View($this->dir);
    }

    protected function tearDown(): void
    {
        array_map('unlink', glob("{$this->dir}/*.php"));
        rmdir($this->dir);
    }

    public function testRendersPageInsideLayoutWithSharedData(): void
    {
        $this->view->share(['site' => 'Knihovna']);

        self::assertSame(
            '<main><p>Čapek &amp; spol. / Knihovna</p></main>',
            $this->view->render('page', ['name' => 'Čapek & spol.']),
        );
    }

    public function testPageDataOverridesSharedData(): void
    {
        $this->view->share(['site' => 'Knihovna']);

        self::assertSame('<p>x / Jiná</p>', $this->view->partial('page', ['name' => 'x', 'site' => 'Jiná']));
    }
}
