<?php

use Toneflix\Cuttly\Facades\Cuttly;
use ToneflixCode\CuttlyPhp\Cuttly as CuttlyPhp;

test('can call Cuttly from facade', function () {
    expect(Cuttly::init())->toBeInstanceOf(CuttlyPhp::class);
});
