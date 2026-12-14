<?php

declare(strict_types=1);

namespace App\View;

/**
 * Renders plain PHP templates from the templates/ directory.
 * Templates receive their data as local variables and can include partials via $this->partial().
 */
final class View
{
    /** @var array<string, mixed> Data available in every template */
    private array $shared = [];

    public function __construct(private readonly string $templateDir)
    {
    }

    /**
     * Makes values (e.g. the CSRF service) available to all templates.
     *
     * @param array<string, mixed> $data
     */
    public function share(array $data): void
    {
        $this->shared = [...$this->shared, ...$data];
    }

    /**
     * Renders a page template wrapped in a layout. The layout receives the page HTML as $content.
     *
     * @param array<string, mixed> $data
     */
    public function render(string $template, array $data = [], string $layout = 'layout'): string
    {
        $content = $this->partial($template, $data);

        return $this->partial($layout, [...$data, 'content' => $content]);
    }

    /**
     * Renders a single template without a layout.
     *
     * @param array<string, mixed> $data
     */
    public function partial(string $template, array $data = []): string
    {
        extract([...$this->shared, ...$data], EXTR_SKIP);
        ob_start();

        try {
            require "{$this->templateDir}/{$template}.php";

            return (string) ob_get_contents();
        } finally {
            ob_end_clean();
        }
    }
}
