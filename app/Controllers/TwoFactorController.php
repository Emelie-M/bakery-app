<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Domain\Models\TwoFactorAuthModel;
use App\Domain\Models\UserModel;
use App\Helpers\AuthSession;
use App\Helpers\FlashMessage;
use App\Helpers\SessionManager;
use DI\Container;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use RobThree\Auth\Providers\Qr\BaconQrCodeProvider;
use RobThree\Auth\TwoFactorAuth;

class TwoFactorController extends BaseController
{
    private const MAX_ATTEMPTS = 5;

    public function __construct(
        Container $container,
        private TwoFactorAuthModel $twoFactorModel,
        private UserModel $userModel
    ) {
        parent::__construct($container);
    }

    /**
     * Create the TwoFactorAuth object used by every method.
     */
    private function createTwoFactorAuth(): TwoFactorAuth
    {
        // TODO: Create an SVG QR code provider and a TwoFactorAuth instance
        //       with your store's name as the issuer.
        $qrProvider = new BaconQrCodeProvider(4, '#ffffff', '#000000', 'svg');
        return new TwoFactorAuth($qrProvider, 'Coeur Sucre');
    }

    /**
     * Display the QR code to enable 2FA (GET /2fa/setup).
     */
    public function showSetup(Request $request, Response $response, array $args): Response
    {
        // TODO: 1. If the user already has 2FA enabled, set an error flash message
        //          using the FlashMessage helper class and redirect to 'user.dashboard'.
        $id = $_SESSION['user_id'];
        if ($this->twoFactorModel->isEnabled($id)) {
            FlashMessage::error('2FA is already enabled!');
            return $this->redirect($request, $response, 'user.dashboard');
        }
        // TODO: 2. Reuse the secret saved in the session under '2fa_setup_secret'.
        //          If there is none, create a new secret and save it there.
        $tfa = $this->createTwoFactorAuth();
        if (isset($_SESSION['2fa_setup_secret'])) {
            $secret = $_SESSION['2fa_setup_secret'];
        } else {

            $secret = $tfa->createSecret();
            $_SESSION['2fa_setup_secret'] = $secret;
        }
        // TODO: 3. Generate the QR code data URI, using the user's email as the label.
        $email = $_SESSION['user_email'];
        $qrCodeDataUri = $tfa->getQRCodeImageAsDataUri($email, $secret, 200);
        // TODO: 4. Render 'auth/2fa-setup.php' with 'title', 'qrCodeDataUri', and 'secret'.
        $data = [
            'title' => 'Enable Two-Factor Authentication',
            'qrCodeDataUri' => $qrCodeDataUri,
            'secret' => $secret
        ];

        return $this->render($response, 'auth/2fa-setup.php', $data);
    }

    /**
     * Check the first code and enable 2FA (POST /2fa/setup).
     */
    public function enable(Request $request, Response $response, array $args): Response
    {
        // TODO: 1. Read the setup secret from the session. If it is missing,
        //          set an error flash message and redirect to '2fa.setup'.
        $secret = $_SESSION['2fa_setup_secret'] ?? null;

        if ($secret === null) {
            FlashMessage::error('Your 2FA setup has expired!');

            return $this->redirect($request, $response, '2fa.setup');
        }


        // TODO: 2. If the submitted code is not valid for that secret, set an
        //          error flash message and redirect to '2fa.setup'.
        $data = $request->getParsedBody();
        $code = $data['code'] ?? '';
        $tfa = $this->createTwoFactorAuth();
        if (!$tfa->verifyCode($secret, $code)) {
            FlashMessage::error('Invalid verification code!');

            return $this->redirect($request, $response, '2fa.setup');
        }
        // TODO: 3. Save the secret in the database, remove it from the session,
        //          set a success flash message, and redirect to 'user.dashboard'.
        $userId = (int) $_SESSION['user_id'];

        $this->twoFactorModel->enable($userId, $secret);

        unset($_SESSION['2fa_setup_secret']);

        FlashMessage::success('Two-factor authentication has been enabled!');

        return $this->redirect($request, $response, 'user.dashboard');
    }

    /**
     * Display the code form during login (GET /2fa/verify).
     */
    public function showVerify(Request $request, Response $response, array $args): Response
    {
        // TODO: If there is no pending login ('2fa_pending_user_id' in the session),
        //       redirect to 'auth.login'. Otherwise, render 'auth/2fa-verify.php'.
        if (!isset($_SESSION['2fa_pending_user_id'])) {
            return $this->redirect($request, $response, 'auth.login');
        }

        $data = [
            'title' => 'Two Factor Verification'
        ];

        return $this->render($response, 'auth/2fa-verify.php', $data);
    }

    /**
     * Check the code and complete the login (POST /2fa/verify).
     */
    public function verify(Request $request, Response $response, array $args): Response
    {
        // TODO: 1. Read the pending user ID from the session. If there is none,
        //          redirect to 'auth.login'.
        $userId = $_SESSION['2fa_pending_user_id'] ?? null;

        if ($userId === null) {
            return $this->redirect($request, $response, 'auth.login');
        }


        // TODO: 2. If the submitted code is not valid for the user's stored secret:
        //          - add 1 to the '2fa_attempts' counter in the session
        //          - after MAX_ATTEMPTS failures, cancel the pending login (see the
        //            hints), set an error flash message, and redirect to 'auth.login'
        //          - otherwise, set an error flash message and redirect to '2fa.verify'
        $user = $this->userModel->findById($userId);

        $secret = $this->twoFactorModel->getSecret($userId);

        $data = $request->getParsedBody();
        $code = $data['code'] ?? '';

        $tfa = $this->createTwoFactorAuth();
        if ($secret === null || !$tfa->verifyCode($secret, $code)) {
            if (!isset($_SESSION['2fa_attempts'])) {
                $_SESSION['2fa_attempts'] = 0;
            }

            $_SESSION['2fa_attempts']++;

            if ($_SESSION['2fa_attempts'] >= self::MAX_ATTEMPTS) {
                unset($_SESSION['2fa_pending_user_id']);
                unset($_SESSION['2fa_attempts']);

                FlashMessage::error('Too many incorrect codes!');

                return $this->redirect($request, $response, 'auth.login');
            }

            FlashMessage::error('Invalid verification code!');

            return $this->redirect($request, $response, '2fa.verify');
        }
        // TODO: 3. Otherwise, complete the login (see How the Login Works), and
        //          redirect by role as in authenticate().
        unset($_SESSION['2fa_pending_user_id']);
        unset($_SESSION['2fa_attempts']);

        AuthSession::login($user);

        FlashMessage::success('Welcome ' . $user['first_name'] . '!');

        if ($user['role'] == 'admin') {
            return $this->redirect($request, $response, 'admin.dashboard');
        } else {
            return $this->redirect($request, $response, 'user.dashboard');
        }
    }

    /**
     * Display the password confirmation form (GET /2fa/disable).
     */
    public function showDisable(Request $request, Response $response, array $args): Response
    {
        // TODO: Render 'auth/2fa-disable.php' with the title 'Disable 2FA'.
        $data = [
            'title' => 'Disable 2FA'
        ];

        return $this->render($response, 'auth/2fa-disable.php', $data);
    }

    /**
     * Disable 2FA after confirming the password (POST /2fa/disable).
     */
    public function disable(Request $request, Response $response, array $args): Response
    {
        // TODO: 1. Look up the logged-in user. If the submitted password does not
        //          match their password hash, set an error flash message and
        //          redirect to '2fa.disable.show'.
        $userId = $_SESSION['user_id'];
        $user = $this->userModel->findById($userId);

        $data = $request->getParsedBody();
        $password = $data['password'] ?? '';

        if (!password_verify($password, $user['password_hash'])) {
            FlashMessage::error('Incorrect password!');

            return $this->redirect($request, $response, '2fa.disable.show');
        }

        // TODO: 2. Disable 2FA, set a success flash message, and redirect to 'user.dashboard'.
        $this->twoFactorModel->disable($userId);

        FlashMessage::success('Two-factor authentication has been disabled!');

        return $this->redirect($request, $response, 'user.dashboard');
    }
}
