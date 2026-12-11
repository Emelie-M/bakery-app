<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Helpers\SessionManager;
use App\Helpers\TranslationHelper;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;

class LocaleMiddleware implements MiddlewareInterface
{
    public function __construct(private TranslationHelper $translator) {}

    public function process(Request $request, RequestHandler $handler): ResponseInterface
    {
        // TODO: 1. Read the locale saved in the session under the key 'locale'.
        $locale = $_SESSION['locale'] ?? null;
        // TODO: 2. If a locale is saved and it is available, set it on the translator.
        //          Otherwise, keep the default locale.
        if ($locale !== null && $this->translator->isLocaleAvailable($locale)) {
            $this->translator->setLocale($locale);
        }
        // TODO: 3. Pass the request to the next handler.
        return $handler->handle($request);
    }
}
