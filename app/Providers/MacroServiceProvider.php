<?php

namespace App\Providers;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\ServiceProvider;

class MacroServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {

        Response::macro('success', function (array $data = [], int $statusCode = 200) {
            return Response::json(
                array_merge(['success' => true], $data),
                $statusCode
            );
        });

        Response::macro('error', function (array $data) {
            $statusCode = Arr::get($data, 'statusCode', 400);
            unset($data['statusCode']);
            return Response::json(array_merge($data, ['success' => false]), $statusCode);
        });
    }
}
