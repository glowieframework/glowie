<?php

namespace Glowie\Middlewares;

use Glowie\Core\Http\Middleware;
use Glowie\Core\Http\Response;

/**
 * CSRF token validation middleware for Glowie application.
 * @category Middleware
 * @package glowieframework/glowie
 * @author Glowie
 * @copyright Copyright (c) Glowie
 * @license MIT
 * @link https://glowie.gabrielsilva.dev.br
 * @see https://glowie.gabrielsilva.dev.br/docs/latest/forms-and-data/csrf-protection
 */
class ValidateCsrfToken extends Middleware
{

    /**
     * The middleware handler.
     * @return bool Should return true on success or false on fail.
     */
    public function handle()
    {
        // Skips HEAD or OPTIONS requests
        if (request()->isHead() || request()->isOptions()) return true;

        // Checks the Sec-Fetch-Site header
        $header = request()->getHeader('Sec-Fetch-Site');
        if ($header === 'same-origin' || $header === 'same-site') return true;

        // Retrieves the token from body or header
        $token = request()->get('_token', request()->getHeader('X-CSRF-TOKEN'));

        // Validates the token
        if (is_empty($token)) return false;
        return request()->checkCsrfToken($token);
    }

    /**
     * Called if the middleware handler returns false.
     */
    public function fail()
    {
        // Sets a JSON response
        if (request()->acceptsJson()) {
            return response([
                'status' => false,
                'error' =>  __('errors.page_expired')
            ], Response::HTTP_PAGE_EXPIRED);
        }

        // Sets a HTTP 419 response
        abort(Response::HTTP_PAGE_EXPIRED);
    }
}
