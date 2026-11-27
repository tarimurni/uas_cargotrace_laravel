<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->shouldRenderJsonWhen(function ($request, Throwable $e) {
            return $request->is('api/*') || $request->expectsJson();
        });

        // Graceful handling for 419 TokenMismatchException / Page Expired
        $exceptions->render(function (Throwable $e, \Illuminate\Http\Request $request) {
            $isCsrfMismatch = $e instanceof \Illuminate\Session\TokenMismatchException
                || ($e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface && $e->getStatusCode() === 419)
                || ($e->getPrevious() instanceof \Illuminate\Session\TokenMismatchException);

            if ($isCsrfMismatch) {
                if ($request->is('api/*') || $request->expectsJson()) {
                    return response()->json([
                        'message' => 'CSRF token mismatch. Sesi telah habis.',
                    ], 419);
                }

                $message = 'Halaman diperbarui karena sesi habis, silakan ulangi.';
                $previous = url()->previous();

                $target = ($previous && $previous !== url()->current())
                    ? redirect()->back()
                    : (auth()->check() ? redirect()->route('dashboard') : redirect()->route('login'));

                return $target
                    ->withInput($request->except(['_token', 'password', 'password_confirmation']))
                    ->with('status', $message)
                    ->with('error', $message);
            }

            if ($request->is('api/*') || $request->expectsJson()) {
                if ($e instanceof \Illuminate\Validation\ValidationException) {
                    return response()->json([
                        'message' => $e->getMessage(),
                        'errors' => $e->errors(),
                    ], 422);
                }

                if ($e instanceof \Illuminate\Auth\AuthenticationException) {
                    return response()->json([
                        'message' => 'Unauthenticated.',
                    ], 401);
                }

                if ($e instanceof \Illuminate\Auth\Access\AuthorizationException ||
                    $e instanceof \Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException) {
                    return response()->json([
                        'message' => 'This action is unauthorized.',
                    ], 403);
                }

                if ($e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException ||
                    $e instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException) {
                    return response()->json([
                        'message' => 'Resource not found.',
                    ], 404);
                }

                if ($e instanceof \App\Exceptions\InvalidStatusTransitionException) {
                    return response()->json([
                        'message' => $e->getMessage(),
                    ], 422);
                }

                if ($e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface) {
                    return response()->json([
                        'message' => $e->getMessage() ?: 'Http Error',
                    ], $e->getStatusCode());
                }

                // Internal server errors: mask sensitive stack trace
                return response()->json([
                    'message' => 'An unexpected server error occurred.',
                ], 500);
            }
        });
    })->create();
