
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Auth\AuthenticationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (Throwable $e, Request $request) {
            if ($e instanceof AuthenticationException) {
                return null;
            }

            $code = $e instanceof HttpExceptionInterface
                ? $e->getStatusCode()
                : 500;

            return response()->view('errors.generic', [
                'code' => $code,
                'message' => match ($code) {
                    403 => 'You do not have permission to access this page.',
                    404 => 'The requested page could not be found.',
                    419 => 'Your session has expired. Please refresh and try again.',
                    500 => 'Something went wrong on our server.',
                    default => 'An unexpected error occurred.',
                },
            ], $code);
        });
    })->create();
