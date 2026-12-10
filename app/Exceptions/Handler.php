<?php

namespace App\Exceptions;

use Throwable;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use App\Support\ErrorPageBranding;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
        'voip_secret',
        'sip_secret',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    protected function renderExceptionResponse($request, Throwable $exception)
    {
        $status = $this->isHttpException($exception) ? $exception->getStatusCode() : 500;
        if (! $request->expectsJson() && ($status === 404 || $status >= 500)) {
            return response()->view('errors.page', [
                'status' => $status === 404 ? 404 : 500,
                'brand' => ErrorPageBranding::resolve(),
            ], $status, $this->isHttpException($exception) ? $exception->getHeaders() : []);
        }

        return parent::renderExceptionResponse($request, $exception);
    }
}
