<?php

namespace Glowie\Controllers;

use Glowie\Core\Http\Controller;

/**
 * Base controller for Glowie application.
 * @category Controller
 * @package glowieframework/glowie
 * @author Glowie
 * @copyright Copyright (c) Glowie
 * @license MIT
 * @link https://glowie.gabrielsilva.dev.br
 * @see https://glowie.gabrielsilva.dev.br/docs/latest/basic-application-modules/controllers
 */
class BaseController extends Controller
{

    /**
     * This method will be called before any other methods from this controller.
     */
    public function init()
    {
        // Create something awesome
    }
}
