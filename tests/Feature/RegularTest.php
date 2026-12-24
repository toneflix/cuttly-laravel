<?php

use Toneflix\Cuttly\Cuttly;

beforeEach(function () {
    throttleLiveApi();

    $this->link = 'https://facebook.com/marxemi';
});

test('can shorten link', function () {
    retryWhenThrottled(function () {
        $cuttly = new Cuttly;

        $create = $cuttly->regular()->noTitle()->public()->name('john'.rand())->shorten($this->link);
        $cuttly->regular()->delete($create->shortLink);

        expect($create->fullLink)->toBe($this->link);
    });
})->group('live');

test('can shorten link with minimal params', function () {
    retryWhenThrottled(function () {
        $cuttly = new Cuttly;

        $create = $cuttly->regular()->shorten($this->link);
        $cuttly->regular()->delete($create->shortLink);

        expect($create->fullLink)->toBe($this->link);
    });
})->group('live');

/**
 * Test if links can be edited
 */
test('can edit link', function () {
    retryWhenThrottled(function () {
        $name = 'john'.rand();
        $cuttly = new Cuttly;

        $create = $cuttly->regular()->noTitle()->public()->name('john1'.mt_rand())->shorten($this->link);
        $edit = $cuttly->regular()->noTitle()->name($name)->edit($create->shortLink);
        $cuttly->regular()->delete(explode('john', $create->shortLink)[0].$name);

        expect($edit->status)->toBe(1);
    });
})->group('live');

/**
 * Test if links can be deleted
 */
test('can delete link', function () {
    retryWhenThrottled(function () {
        $cuttly = new Cuttly;

        $create = $cuttly->regular()->noTitle()->public()->name('john2'.mt_rand())->shorten($this->link);
        $delete = $cuttly->regular()->delete($create->shortLink);

        expect($delete->status)->toBe(1);
    });
})->group('live');

/**
 * Test if links stats can be aquired
 */
test('can get stats', function () {
    retryWhenThrottled(function () {
        $cuttly = new Cuttly;

        $create = $cuttly->regular()->noTitle()->public()->name('john3'.mt_rand())->shorten($this->link);
        $stats = $cuttly->regular()->stats($create->shortLink);
        $cuttly->regular()->delete($create->shortLink);

        expect($stats->fullLink)->toBe($this->link);
        expect($stats->shortLink)->toBe($create->shortLink);
    });
})->group('live');
