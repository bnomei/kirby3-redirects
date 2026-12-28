<?php

declare(strict_types=1);

namespace Bnomei;

use Kirby\Cms\File;
use Kirby\Cms\Page;
use Kirby\Toolkit\V;
use Kirby\Uuid\Uuid;

class Redirect
{
    private ?string $fromuri;

    private ?string $touri;

    private int $code;

    public function __construct(?string $fromuri = null, ?string $touri = null, string|int|null $code = 301)
    {
        $this->fromuri = $fromuri;
        $this->touri = $touri;
        $this->code = self::normalizeCode($code);
    }

    public function set(string $fromuri, string $touri, string|int|null $code = 301): self
    {
        $this->fromuri = $fromuri;
        $this->touri = $touri;
        $this->code = self::normalizeCode($code);

        return $this;
    }

    public function matches(string $url): bool
    {
        $from = rtrim($this->from(), '/');

        // plain string
        if (in_array($url, [
            $from,
            $from.'/', // issue #10
        ])) {
            return true;
        }

        $mightBeRegex = false;
        if (str_contains($from, '.*') ||
            str_contains($from, '.+') ||
            str_contains($from, '\\') ||
            str_contains($from, '[') ||
            str_contains($from, '+') ||
            str_contains($from, '/?') ||
            str_contains($from, '*') ||
            str_contains($from, '(') ||
            str_contains($from, '|') ||
            str_contains($from, '{') ||
            str_contains($from, '$') ||
            str_contains($from, '^') ||
            str_contains($from, '<')) {
            $mightBeRegex = true;
        }

        if ($mightBeRegex === false) {
            return false;
        }

        // regex
        $pattern = '~^'.$from.'$~'; // regex delimiters
        if (preg_match($pattern, $url, $matches) === 1) {
            if (count($matches) > 1) {
                foreach ($matches as $key => $value) {
                    $this->touri = str_replace('$'.$key, $value, $this->touri ?? '');
                }
            }

            return true;
        }

        return false;
    }

    public function from(): string
    {
        return trim($this->fromuri ?? '');
    }

    public function to(): string
    {
        return trim($this->touri ?? '');
    }

    public function code(): int
    {
        return $this->code;
    }

    public function toArray(): array
    {
        return [
            'fromuri' => $this->from(),
            'touri' => $this->to(),
            'code' => '_'.$this->code(),
        ];
    }

    public function __debugInfo(): array
    {
        return $this->toArray();
    }

    public static function url(string $url): string
    {
        // Resolve Kirby UUIDs stored by the link field (page:// and file://)
        if (str_starts_with($url, 'page://') || str_starts_with($url, 'file://')) {
            $model = Uuid::from($url)?->model();

            return $model instanceof Page || $model instanceof File ? $model->url() : '/';
        }

        $id = '/'.trim($url, '/');
        $page = page($id);
        if ($page) {
            return url($page->url());
        }

        if (V::url($url)) {
            return url($url);
        }

        return url($url);
    }

    public static function normalizeCode(string|int|null $code): int
    {
        if (is_string($code)) {
            $code = intval(str_replace('_', '', $code));
        }
        if (! $code) {
            $code = 301;
        }

        return $code;
    }
}
