<?php

use Illuminate\Support\Facades\DB;

it('boots the application', function () {
    $this->get('/')->assertOk();
});

it('runs tests against the isolated MariaDB test database', function () {
    expect(DB::connection()->getDatabaseName())->toBe('penro_foreshore_db_test');
});

it('uses the Manila timezone', function () {
    expect(config('app.timezone'))->toBe('Asia/Manila');
});
