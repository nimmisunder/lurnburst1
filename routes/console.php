<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('lurnburst:about', function () {
    $this->comment('LurnBurst interview marketplace starter');
})->purpose('Display LurnBurst starter information');
