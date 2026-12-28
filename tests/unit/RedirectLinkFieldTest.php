<?php

/**
 * Tests for resolving targets stored by the Kirby `link` field in `touri`.
 *
 * The link field stores its value as one of:
 *   - `page://<uuid>`  (page picked in the panel)
 *   - `file://<uuid>`  (file picked in the panel)
 *   - `https://...`    (external URL)
 *   - any string       (custom option: plain paths and regex targets like `/blog/$1`)
 *
 * `Bnomei\Redirect::url()` must turn all of these into an absolute URL that can
 * be passed to `Header::redirect()`.
 *
 * Note: the plugin's phpunit.xml only collects `./tests/unit/*Test.php`.
 * When merging, place this file in `tests/unit/` so that `composer test` runs it.
 *
 * Extending with a real Kirby test instance:
 *   The plugin bootstraps a Kirby instance in `tests/index.php` using the
 *   content in `tests/content`. To assert a full round trip, give a test page a
 *   fixed UUID by adding `Uuid: abc123` to its content file (e.g.
 *   `tests/content/projects/ahmic/default.txt`) and then assert:
 *
 *     expect(Redirect::url('page://abc123'))
 *         ->toEqual(page('projects/ahmic')->url());
 *
 *   The same works for files via a `Uuid:` entry in the file's `.txt` meta file
 *   and `file://<uuid>`.
 */

use Bnomei\Redirect;
use Kirby\Cms\App;

/**
 * Returns true when a booted Kirby instance is available.
 * Without it, UUID lookups cannot run and the related tests are skipped.
 */
function redirectLinkFieldHasKirby(): bool
{
    if (! class_exists(App::class)) {
        return false;
    }

    try {
        return App::instance(null, true) !== null;
    } catch (Throwable) {
        return false;
    }
}

test('external url from link field is returned unchanged', function () {
    // Sanity check: the "url" option of the link field stores a plain URL,
    // which must still be passed through as before.
    expect(Redirect::url('https://example.com'))->toEqual('https://example.com');
});

test('custom path from link field still resolves as before', function () {
    // The "custom" option keeps old text entries (e.g. "/") working.
    expect(Redirect::url('/'))->toBeString()->not->toBeEmpty();
})->skip(fn () => ! redirectLinkFieldHasKirby(), 'requires a Kirby instance');

test('page uuid from link field does not crash and returns a string', function () {
    // An unknown UUID must not throw; it falls back to '/'.
    try {
        $result = Redirect::url('page://validuuid');
    } catch (Throwable $e) {
        $this->fail('Redirect::url() threw for page:// uuid: '.$e->getMessage());
    }

    expect($result)->toBeString()->not->toBeEmpty();
})->skip(fn () => ! redirectLinkFieldHasKirby(), 'requires a Kirby instance');

test('file uuid from link field does not crash and returns a string', function () {
    try {
        $result = Redirect::url('file://validuuid');
    } catch (Throwable $e) {
        $this->fail('Redirect::url() threw for file:// uuid: '.$e->getMessage());
    }

    expect($result)->toBeString()->not->toBeEmpty();
})->skip(fn () => ! redirectLinkFieldHasKirby(), 'requires a Kirby instance');

test('page uuid of an existing page resolves to its url', function () {
    // Uses a page from the plugin's test content. Only a UUID that is already
    // stored in the content file is used, because calling $page->uuid() on a
    // page without one would make Kirby write a new UUID into the fixture.
    // Add e.g. "Uuid: ahmictestuuid" to tests/content/projects/ahmic/default.txt
    // to enable this test.
    $page = page('projects/ahmic');
    if (! $page) {
        $this->markTestSkipped('test page projects/ahmic not found');
    }

    $stored = $page->content()->get('uuid')->value();
    if (empty($stored)) {
        $this->markTestSkipped('fixture page has no stored Uuid field');
    }

    expect(Redirect::url('page://'.$stored))->toEqual($page->url());
})->skip(fn () => ! redirectLinkFieldHasKirby(), 'requires a Kirby instance');
