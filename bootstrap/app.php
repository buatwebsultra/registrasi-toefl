<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // SECURITY: Add security headers to all responses
        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);

        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'operator' => \App\Http\Middleware\OperatorMiddleware::class,
            'participant' => \App\Http\Middleware\ParticipantMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Handle File/Post Too Large errors (413) with a clear user-friendly message
        $exceptions->render(function (\Illuminate\Http\Exceptions\PostTooLargeException $e, $request) {
            $maxLabel = $request->is('admin/gallery*') ? '10MB' : '1MB';
            $message = "Ukuran file yang Anda unggah terlalu besar dan melebihi batas maksimal ({$maxLabel}). Silakan kompres atau pilih file yang lebih kecil.";

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 413);
            }

            $fallbackUrl = $request->is('admin/gallery*')
                ? route('admin.gallery.index')
                : url('/');

            return redirect()->to(url()->previous() ?: $fallbackUrl)
                ->with('error', $message);
        });
    })->create();
