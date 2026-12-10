<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'peran' => \App\Http\Middleware\PeranMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Throwable $e, Request $request) {
            // Hanya untuk API. Halaman web tetap memakai perilaku bawaan Laravel.
            if (!$request->is('api/*')) {
                return null;
            }

            $balas = fn (int $kode, string $pesan, array $tambahan = []) => response()->json(
                ['success' => false, 'message' => $pesan, 'data' => null] + $tambahan,
                $kode
            );

            if ($e instanceof \Illuminate\Validation\ValidationException) {
                return $balas(422, 'Validasi gagal.', ['errors' => $e->errors()]);
            }

            if ($e instanceof \Illuminate\Auth\AuthenticationException) {
                return $balas(401, 'Token tidak valid atau sudah kedaluwarsa. Silakan login kembali.');
            }

            if ($e instanceof \Illuminate\Auth\Access\AuthorizationException) {
                return $balas(403, 'Anda tidak berhak mengakses data ini.');
            }

            if ($e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
                return $balas(404, 'Data tidak ditemukan.');
            }

            if ($e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface) {
                $kode = $e->getStatusCode();
                $pesan = match (true) {
                    $kode === 404 => 'Data tidak ditemukan.',
                    $kode === 405 => 'Metode HTTP tidak diizinkan.',
                    $kode === 429 => 'Terlalu banyak percobaan. Coba lagi sebentar.',
                    $e->getMessage() !== '' => $e->getMessage(),
                    default => 'Permintaan tidak dapat diproses.',
                };

                return $balas($kode, $pesan);
            }

            // Selain itu: 500. Pesan generik, TANPA stack trace. Detailnya tetap tercatat di storage/logs.
            return $balas(500, 'Terjadi kesalahan pada server.');
        });
    })->create();