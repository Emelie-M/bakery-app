<?php

declare(strict_types=1);

namespace App\Domain\Models;

use App\Helpers\Core\PDOService;

class TwoFactorAuthModel extends BaseModel
{
    public function __construct(PDOService $pdoService)
    {
        parent::__construct($pdoService);
    }

    /**
     * Enable 2FA for the user by saving their secret.
     */
    public function enable(int $userId, string $secret): void
    {
        // TODO: Insert a row into the two_factor_auth table with the
        //       user_id and secret columns.
        $sql = "INSERT INTO two_factor_auth (user_id, secret)
                VALUES (:user_id, :secret)";

        $params = [
            'user_id' => $userId,
            'secret' => $secret
        ];

        $this->execute($sql, $params);
    }

    /**
     * Disable 2FA for the user.
     */
    public function disable(int $userId): void
    {
        // TODO: Delete the user's row from the two_factor_auth table.
        $sql = "DELETE FROM two_factor_auth WHERE user_id = :user_id";

        $params = [
            'user_id' => $userId
        ];

        $this->execute($sql, $params);
    }

    /**
     * Return true if the user has 2FA enabled.
     */
    public function isEnabled(int $userId): bool
    {
        // TODO: Check whether the two_factor_auth table has a row
        //       for this user_id.
        $sql = "SELECT * FROM two_factor_auth WHERE user_id = :user_id";

        $params = [
            'user_id' => $userId
        ];

        if($this->selectOne($sql, $params) == false){
            return false;
        }
        else{
            return true;
        }
    }

    /**
     * Return the user's TOTP secret, or null if 2FA is disabled.
     */
    public function getSecret(int $userId): ?string
    {
        // TODO: Return the secret column of the user's row in the
        //       two_factor_auth table, or null if there is no row.
        $sql = "SELECT secret FROM two_factor_auth WHERE user_id = :user_id";

        $params = [
            'user_id' => $userId
        ];



        if ($this->selectOne($sql, $params) === false) {
            return null;
        }
        else{
            return $result = $this->selectOne($sql, $params)['secret'];
        }
    }
}
