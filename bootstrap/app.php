<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
            $middleware->alias([
        'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
        'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
        'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
    ]);
    })
->withExceptions(function (Exceptions $exceptions): void {

    $exceptions->shouldRenderJsonWhen(
        fn (Request $request, Throwable $exception): bool =>
            $request->is('api/*') || $request->expectsJson()
    );

    $exceptions->render(function (
        Throwable $exception,
        Request $request
    ) {

        if (! $request->is('api/*')) {
            return null;
        }

        $status = 500;
        $message = 'An unexpected error occurred.';
        $errors =(object)[];

        if ($exception instanceof ValidationException) {

            $status = 422;
            $message = 'The given data was invalid.';
            $errors = $exception->errors();

        } elseif ($exception instanceof AuthenticationException) {

            $status = 401;
            $message = 'Unauthenticated.';

        } elseif ($exception instanceof AuthorizationException) {

            $status = 403;
            $message = 'You are not authorized to perform this action.';

        } elseif ($exception instanceof HttpExceptionInterface) {

            $status = $exception->getStatusCode();

            $message = match ($status) {
                404 => 'The requested resource was not found.',
                409 => 'The request conflicts with the current state.',
                default => $status >= 500
                    ? 'An unexpected error occurred.'
                    : ($exception->getMessage() ?: 'The request could not be completed.'),
            };
        }
        \Illuminate\Support\Facades\Log::error('API Exception', [
    'message' => $exception->getMessage(),
    'class' => get_class($exception),
    'file' => $exception->getFile(),
    'line' => $exception->getLine(),
    'trace' => $exception->getTraceAsString(),
]);

        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' =>  [
         'exception' => get_class($exception),
        'message' => $exception->getMessage(),
        'class' => get_class($exception),
        'file' => $exception->getFile(),
        'line' => $exception->getLine(),
        'trace' => $exception->getTraceAsString(),
 

            ],
        ], $status);

    });

})->create();
