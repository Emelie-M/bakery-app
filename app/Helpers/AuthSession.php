<?php

declare(strict_types=1);

namespace App\Helpers;

class AuthSession
{
    /**
     * Log the user in: issue a new session ID and store the user's session keys.
     */
    public static function login(array $user): void
    {
        // TODO: Move here the code from your Lab 9 authenticate() method that
        //       regenerates the session ID and stores the session keys
        //       (user_id, user_email, user_name, user_role, is_authenticated).

        SessionManager::regenerate();
        // TODO: Store the user in the session (see the Session Keys table below).
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['is_authenticated'] = true;
    }
}
