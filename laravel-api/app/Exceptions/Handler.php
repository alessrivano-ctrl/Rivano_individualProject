<?php

namespace App\Exceptions;

use App\Traits\ApiResponses;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

/**
 * The single place where every exception on an api/* URL becomes JSON in the
 * standard error format: {"errors": [{"status", "message", "source"}]}
 */
class Handler extends ExceptionHandler
{
    use ApiResponses;

    // Exception class  =>  the method below that turns it into a list of errors
    protected array $handlers = [
        ValidationException::class => 'handleValidation',
        ModelNotFoundException::class => 'handleModelNotFound',
        NotFoundHttpException::class => 'handleNotFound',
        AuthenticationException::class => 'handleAuthentication',
    ];

    public function render($request, Throwable $exception)
    {
        // Web pages keep Laravel's normal error pages
        if (! $request->is('api/*')) {
            return parent::render($request, $exception);
        }

        // A known exception: use its own handler method
        foreach ($this->handlers as $class => $method) {
            if ($exception instanceof $class) {
                return $this->error($this->$method($exception));
            }
        }

        // Anything else: take the status from the exception (e.g. 405) or use 500
        $status = $exception instanceof HttpExceptionInterface
            ? $exception->getStatusCode()
            : 500;

        // Never leak internal messages in production
        $message = $status === 500 && ! config('app.debug')
            ? 'An unexpected error occurred.'
            : ($exception->getMessage() ?: class_basename($exception));

        return $this->error([
            [
                'status' => $status,
                'message' => $message,
                // The file and line are only shown while APP_DEBUG is true
                'source' => config('app.debug')
                    ? 'Line: '.$exception->getLine().': '.$exception->getFile()
                    : '',
            ],
        ]);
    }

    // 422: one error object per invalid field
    protected function handleValidation(ValidationException $exception): array
    {
        $errors = [];

        foreach ($exception->errors() as $field => $messages) {
            foreach ($messages as $message) {
                $errors[] = [
                    'status' => 422,
                    'message' => $message,
                    'source' => $field,
                ];
            }
        }

        return $errors;
    }

    // 404: route model binding could not find the row (e.g. /schedules/9999)
    protected function handleModelNotFound(ModelNotFoundException $exception): array
    {
        return [
            [
                'status' => 404,
                'message' => 'The resource cannot be found.',
                'source' => $exception->getModel(),
            ],
        ];
    }

    // 404: the URL does not match any route
    protected function handleNotFound(NotFoundHttpException $exception): array
    {
        return [
            [
                'status' => 404,
                'message' => 'The requested URL does not exist.',
                'source' => request()->path(),
            ],
        ];
    }

    // 401: no token, or an invalid / expired / blacklisted token
    protected function handleAuthentication(AuthenticationException $exception): array
    {
        return [
            [
                'status' => 401,
                'message' => $exception->getMessage(),
                'source' => '',
            ],
        ];
    }
}