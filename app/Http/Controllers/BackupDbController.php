<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Artisan;
use Throwable;

class BackupDbController extends Controller
{
    public function run(): JsonResponse
    {
        if (! app()->isProduction()) {
            return response()->json([
                'success' => false,
                'output' => 'Database backups only run in production.',
            ], 403);
        }

        @set_time_limit(3600);

        try {
            $exitCode = Artisan::call('db:backup', ['--force' => true]);

            return response()->json([
                'success' => $exitCode === 0,
                'output' => trim(Artisan::output()),
            ], $exitCode === 0 ? 200 : 500);
        } catch (Throwable $exception) {
            return response()->json([
                'success' => false,
                'output' => $exception->getMessage(),
            ], 500);
        }
    }
}
