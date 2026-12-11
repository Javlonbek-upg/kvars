<?php

namespace App\Exceptions;

use App\Http\Controllers\SiteController;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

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
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        // Unknown URLs and abort(404): the site's own 404 page in the language of the URL.
        $this->renderable(function (NotFoundHttpException $e, Request $request) {
            if (! $request->expectsJson()) {
                return app(SiteController::class)->notFound($request);
            }
        });
    }
}
