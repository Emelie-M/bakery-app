<?php

namespace App\Controllers;

use App\Helpers\FlashMessage;
use App\Helpers\SessionManager;
use App\Helpers\TranslationHelper;
use DI\Container;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class LocaleController extends BaseController
{
    public function __construct(Container $container, private TranslationHelper $translator)
    {
        parent::__construct($container);
    }

    /**
     * Change the language (POST /locale).
     */
    public function switch(Request $request, Response $response, array $args): Response
    {
        // TODO: 1. Read the 'locale' field from the submitted form.
        $data = $request->getParsedBody();
        $locale = $data['locale'];

        // TODO: 2. If the locale is not available, set the error flash message
        //          trans('locale.invalid') using the FlashMessage helper class.
        if (!$this->translator->isLocaleAvailable($locale)) {
            FlashMessage::error(trans('locale.invalid'));
        } else {
            // TODO: 3. Otherwise:
            //          - save the locale in the session under the key 'locale'
            //          - switch the translator to the new locale as well, so the
            //            success message below is already in the new language
            //          - set the success flash message trans('locale.changed')
            //            using the FlashMessage helper class
            $_SESSION['locale'] = $locale;

            $this->translator->setLocale($locale);

            FlashMessage::success(trans('locale.changed'));
        }
        // TODO: 4. Redirect back to the page the user came from (see the hint below).
        $referer = $request->getHeaderLine('Referer');

        if (str_starts_with($referer, APP_BASE_URL . '/')) {
            return $response
                ->withStatus(302)
                ->withHeader('Location', $referer);
        }

        return $this->redirect($request, $response, 'home.index');
    }
}
