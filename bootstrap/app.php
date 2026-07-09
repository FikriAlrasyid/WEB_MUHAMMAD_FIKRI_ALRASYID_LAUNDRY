<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
        
        $exceptions->render(function (\Illuminate\Database\UniqueConstraintViolationException $e, Request $request) {
            if ($request->wantsJson() || $request->is('api/*')) {
                return response()->json(['message' => 'Data duplikat terdeteksi. Silakan periksa kembali input Anda.'], 422);
            }
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan: Sistem mendeteksi entri ganda (Duplikat). Mohon hindari menekan tombol simpan berkali-kali secara cepat.');
        });
    })->create();
