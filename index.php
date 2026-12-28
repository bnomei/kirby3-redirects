<?php

use Bnomei\Redirects;
use Kirby\Content\Field;
use Kirby\Http\Response;
use Kirby\Http\Route;

if (! class_exists(Redirects::class)) {
    require_once __DIR__.'/vendor/autoload.php';
}

Kirby::plugin('bnomei/redirects', [
    'options' => [
        'code' => 301,
        'querystring' => true,
        'only-empty-results' => false,
        'exact' => null, // associative array of strict request URI => response URI redirects
        'map' => function (): array|Closure|Field {
            return kirby()->site()->redirects(); // @phpstan-ignore-line
        }, // array, closure with structure-field or array
        'shield' => [
            'enabled' => true,
            // catch most basic attacks early
            'generic' => [
                ['fromuri' => '.env', 'touri' => '', 'code' => 404],
                ['fromuri' => '.aws/credentials', 'touri' => '', 'code' => 404],
                ['fromuri' => '.vscode/sftp.json', 'touri' => '', 'code' => 404],
                ['fromuri' => '.git', 'touri' => '', 'code' => 404],
                ['fromuri' => '.gitignore', 'touri' => '', 'code' => 404],
                ['fromuri' => '.gitattributes', 'touri' => '', 'code' => 404],
                ['fromuri' => 'id_rsa', 'touri' => '', 'code' => 404],
                ['fromuri' => 'id_rsa.pub', 'touri' => '', 'code' => 404],
                ['fromuri' => 'known_hosts', 'touri' => '', 'code' => 404],
                ['fromuri' => '.ssh\/.*', 'touri' => '', 'code' => 404],
                ['fromuri' => 'docker-compose.yml', 'touri' => '', 'code' => 404],
                ['fromuri' => 'Dockerfile', 'touri' => '', 'code' => 404],
                ['fromuri' => 'Procfile', 'touri' => '', 'code' => 404],
                ['fromuri' => 'config.php', 'touri' => '', 'code' => 404],
                ['fromuri' => '.htaccess', 'touri' => '', 'code' => 404],
                ['fromuri' => 'web.config', 'touri' => '', 'code' => 404],
                ['fromuri' => 'settings.json', 'touri' => '', 'code' => 404],
                ['fromuri' => 'composer.json', 'touri' => '', 'code' => 404],
                ['fromuri' => 'composer.lock', 'touri' => '', 'code' => 404],
                ['fromuri' => 'package.json', 'touri' => '', 'code' => 404],
                ['fromuri' => 'package-lock.json', 'touri' => '', 'code' => 404],
                ['fromuri' => 'pnpm-lock.yaml', 'touri' => '', 'code' => 404],
                ['fromuri' => 'yarn.lock', 'touri' => '', 'code' => 404],
                ['fromuri' => 'bun.lockb', 'touri' => '', 'code' => 404],
                ['fromuri' => 'Thumbs.db', 'touri' => '', 'code' => 404],
                ['fromuri' => 'desktop.ini', 'touri' => '', 'code' => 404],
                ['fromuri' => '.DS_Store', 'touri' => '', 'code' => 404],
            ],
            'wordpress' => [
                ['fromuri' => 'wp-login.php', 'touri' => '', 'code' => 404],
                ['fromuri' => 'wp-admin', 'touri' => '', 'code' => 404],
                ['fromuri' => 'xmlrpc.php', 'touri' => '', 'code' => 404],
                ['fromuri' => 'wp-content\/plugins\/.*', 'touri' => '', 'code' => 404],
                ['fromuri' => 'wp-content\/themes\/.*', 'touri' => '', 'code' => 404],
                ['fromuri' => 'wp-includes\/.*', 'touri' => '', 'code' => 404],
                ['fromuri' => 'wp-config.php', 'touri' => '', 'code' => 404],
                ['fromuri' => 'wp-admin/admin-ajax.php', 'touri' => '', 'code' => 404],
                ['fromuri' => 'wp-json\/wp\/v2\/.*', 'touri' => '', 'code' => 404],
                ['fromuri' => 'xmlrpc.php?action=pingback.ping', 'touri' => '', 'code' => 404],
            ],
            'joomla' => [
                ['fromuri' => 'administrator/index.php', 'touri' => '', 'code' => 404],
                ['fromuri' => 'administrator\/components\/.*', 'touri' => '', 'code' => 404],
                ['fromuri' => 'components\/com_users\/.*', 'touri' => '', 'code' => 404],
                ['fromuri' => 'components\/com_content\/.*', 'touri' => '', 'code' => 404],
                ['fromuri' => 'components\/com_banners\/.*', 'touri' => '', 'code' => 404],
                // ['fromuri' => 'administrator\/components\/com_joomlaupdate\/.*', 'touri' => '', 'code' => 404],
                // ['fromuri' => 'administrator\/components\/com_admin\/.*', 'touri' => '', 'code' => 404],
            ],
            'drupal' => [
                ['fromuri' => 'user/login', 'touri' => '', 'code' => 404],
                ['fromuri' => 'user/register', 'touri' => '', 'code' => 404],
                ['fromuri' => 'admin\/.*', 'touri' => '', 'code' => 404], // catch-all (1)
                // ['fromuri' => 'admin/config', 'touri' => '', 'code' => 404],
                // ['fromuri' => 'admin/structure', 'touri' => '', 'code' => 404],
                // ['fromuri' => 'admin/people', 'touri' => '', 'code' => 404],
                // ['fromuri' => 'admin/modules', 'touri' => '', 'code' => 404],
                ['fromuri' => 'sites\/default\/files\/.*', 'touri' => '', 'code' => 404],
                ['fromuri' => 'sites/default/settings.php', 'touri' => '', 'code' => 404],
            ],
            'magento' => [
                // ['fromuri' => 'admin\/.*', 'touri' => '', 'code' => 404], // catch-all (1)
                ['fromuri' => 'downloader\/.*', 'touri' => '', 'code' => 404],
                // ['fromuri' => 'api\/.*', 'touri' => '', 'code' => 404], // Kirby API
                ['fromuri' => 'app/etc/local.xml', 'touri' => '', 'code' => 404],
                ['fromuri' => 'app/etc/config.xml', 'touri' => '', 'code' => 404],
                ['fromuri' => 'var/export\/.*', 'touri' => '', 'code' => 404],
                ['fromuri' => 'var/log\/.*', 'touri' => '', 'code' => 404],
                ['fromuri' => 'var/report\/.*', 'touri' => '', 'code' => 404],
                ['fromuri' => 'downloader\/Maged\/.*', 'touri' => '', 'code' => 404],
            ],
            'shopify' => [
                // see catch-all (1)
                // ['fromuri' => 'admin/auth/login', 'touri' => '', 'code' => 404],
                // ['fromuri' => 'admin\/settings\/.*', 'touri' => '', 'code' => 404],
                // ['fromuri' => 'admin\/products\/.*', 'touri' => '', 'code' => 404],
                // ['fromuri' => 'admin\/orders\/.*', 'touri' => '', 'code' => 404],
                // ['fromuri' => 'admin\/themes\/.*', 'touri' => '', 'code' => 404],
                // ['fromuri' => 'admin\/apps\/.*', 'touri' => '', 'code' => 404],
                // ['fromuri' => 'admin\/charges\/.*', 'touri' => '', 'code' => 404],
            ],
        ],
        'cache' => true,
    ],
    'blueprints' => [
        // 'plugin-redirects' => __DIR__ . '/blueprints/sections/redirects.yml',
        'plugin-redirects' => require_once __DIR__.'/blueprints/sections/redirects.php',
        'plugin-redirects3xx' => __DIR__.'/blueprints/sections/redirects3xx.yml',
        'fields/plugin-redirects3xx' => __DIR__.'/blueprints/fields/redirects3xx.yml',
    ],
    'hooks' => [
        'route:after' => function (Route $route, string $path, string $method, $result, bool $final) {
            $allowed = true;
            if (option('bnomei.redirects.only-empty-results')) {
                $allowed = empty($result) === true;
            }
            if ($final === true && $allowed) {
                $kirby = kirby();
                $url = $kirby->url('current').'/';
                $isPanel = str_starts_with($url, $kirby->url('panel').'/');
                $isApi = str_starts_with($url, $kirby->url('api').'/');
                $isMedia = str_starts_with($url, rtrim($kirby->urls()->media(), '/').'/');
                if (! $isPanel && ! $isApi && ! $isMedia) {
                    Redirects::singleton()->redirect();
                }
            }
            if ($final && empty($result)) {
                kirby()->trigger('404:before', compact('route', 'path', 'method'));
            }
        },
        'site.*:after' => function ($event, $site) {
            if ($event->action() !== 'render') {
                Redirects::flush();
            }
        },
        'page.*:after' => function ($event, $page) {
            if ($event->action() !== 'render') {
                Redirects::flush();
            }
        },
        'file.*:after' => function ($event, $file) {
            if ($event->action() !== 'render') {
                Redirects::flush();
            }
        },
    ],
    'siteMethods' => [
        'appendRedirects' => function (array $data) {
            return Redirects::singleton()->append($data);
        },
        'removeRedirects' => function (array $data) {
            return Redirects::singleton()->remove($data);
        },
    ],
    'routes' => [
        [
            'pattern' => 'plugin-redirects/codes',
            'method' => 'GET',
            'action' => function () {
                return Response::json(['codes' => Redirects::codes()]);
            },
        ],
    ],
]);
