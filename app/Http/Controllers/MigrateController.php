<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Throwable;

class MigrateController extends Controller
{
    public function run(Request $request): JsonResponse
    {
        @set_time_limit(600);

        $commands = [];

        try {
            if ($request->boolean('clear_cache')) {
                Artisan::call('optimize:clear');
                $commands[] = 'optimize:clear';
            }

            Artisan::call('migrate', ['--force' => true]);
            $commands[] = 'migrate --force';

            return response()->json([
                'success' => true,
                'commands' => $commands,
                'output' => trim(Artisan::output()),
            ]);
        } catch (Throwable $exception) {
            return response()->json([
                'success' => false,
                'commands' => $commands,
                'output' => trim(Artisan::output()).PHP_EOL.PHP_EOL.'ERROR: '.$exception->getMessage(),
            ], 500);
        }
    }
}
