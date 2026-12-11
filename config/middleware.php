<?php

declare(strict_types=1);

use App\Middleware\ExceptionMiddleware;
use Slim\App;
use App\Middleware\SessionMiddleware;
use App\Middleware\LocaleMiddleware;

return function (App $app) {
    //TODO: Add your middleware here.
    //!NOTE: the error handling middleware MUST be added last.
    //!NOTE: You can add override the default error handler with your custom error handler.
    //* For more details, refer to Slim framework's documentation.
    // Add your middleware here.
    // Start the session at the application level.
    //$app->add(SessionStartMiddleware::class);

    $app->addBodyParsingMiddleware();
    $app->addRoutingMiddleware();

    $app->add(LocaleMiddleware::class);   // Added first, runs second
    $app->add(SessionMiddleware::class);  // Added second, runs first

    $app->add(ExceptionMiddleware::class);
};
