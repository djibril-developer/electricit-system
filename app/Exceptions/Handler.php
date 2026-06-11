<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $levels = [];

    protected $dontReport = [];

    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register()
    {
        $this->reportable(function (Throwable $e) {
            if ($this->shouldReport($e)) {
                try {
                    \App\Models\AuditLog::log(
                        'system_error',
                        'Error: ' . class_basename($e) . ' - ' . $e->getMessage(),
                        'system',
                        0
                    );
                } catch (\Exception $logError) {
                    // Silently fail if audit log can't be written
                }
            }
        });

        $this->renderable(function (Throwable $e, $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => true,
                    'message' => $e->getMessage(),
                ], $this->isHttpException($e) ? $e->getStatusCode() : 500);
            }
        });
    }

    public function render($request, Throwable $e)
    {
        // Handle HTTP exceptions with custom error pages
        if ($this->isHttpException($e)) {
            $statusCode = $e->getStatusCode();

            if (view()->exists("errors.{$statusCode}")) {
                return response()->view("errors.{$statusCode}", [], $statusCode);
            }
        }

        // Handle expired sessions gracefully
        if ($e instanceof \Illuminate\Session\TokenMismatchException) {
            return redirect()->route('login')->with('error', 'Your session expired. Please log in again.');
        }

        // Handle database errors with generic 500 page (in production)
        if ($e instanceof \Illuminate\Database\QueryException && !config('app.debug')) {
            return response()->view('errors.500', [], 500);
        }

        return parent::render($request, $e);
    }
}
