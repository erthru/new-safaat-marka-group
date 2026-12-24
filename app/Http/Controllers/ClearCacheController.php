<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Artisan;
use Throwable;

class ClearCacheController extends Controller
{
    public function run(): JsonResponse
    {
        @set_time_limit(120);

        $commands = [
            'optimize:clear',
            'config:cache',
            'route:cache',
            'view:cache',
        ];

        $outputs = [];

        try {
            foreach ($commands as $command) {
                Artisan::call($command);
                $outputs[$command] = trim(Artisan::output());
            }

            return response()->json([
                'success' => true,
                'commands' => $commands,
                'output' => $outputs,
            ]);
        } catch (Throwable $exception) {
            return response()->json([
                'success' => false,
                'commands' => $commands,
                'output' => $outputs,
                'error' => $exception->getMessage(),
            ], 500);
        }
    }
}
