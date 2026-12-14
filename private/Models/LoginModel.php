<?php

declare(strict_types=1);

namespace App\Models;

use App\DTO\LoginData;
use App\Enums\LoginResult;
use PDO;
use RuntimeException;

final readonly class LoginModel extends BaseModel
{
    private const int LOCKOUT_DURATION = 15 * 60;

    private const string FETCH_LOGIN_ATTEMPTS = <<<'SQL'
        SELECT failed_attempts, last_login_attempt
        FROM login_attempts
        WHERE id = 1
        SQL;

    private const string FETCH_LOGIN_ATTEMPTS_LOCKED = self::FETCH_LOGIN_ATTEMPTS . ' FOR UPDATE';

    private const string FETCH_PASSWORD_HASH = <<<'SQL'
        SELECT password_hash
        FROM admin_credentials
        LIMIT 1
        SQL;

    private const string UPDATE_FAILED_ATTEMPTS = <<<'SQL'
        UPDATE login_attempts
        SET
            failed_attempts = :failed_attempts,
            last_login_attempt = UNIX_TIMESTAMP()
        WHERE id = 1
        SQL;

    public function verifyCredentials(string $inputPassword): LoginResult
    {
        // Get login data.
        $lastLoginData = $this->fetchLoginData();

        // Check if currently locked out.
        $reset = time() >= $lastLoginData->lastLoginAttempt + self::LOCKOUT_DURATION;
        if ($lastLoginData->failedAttempts >= 5 && !$reset) {
            return LoginResult::Locked;
        }

        // Not locked out. Verify password.
        $passwordHash = $this->fetchPasswordHash();
        $correctPassword = password_verify($inputPassword, $passwordHash);

        // Start database transaction.
        $this->pdo->beginTransaction();
        try {
            // Refresh lastLoginData. It could have changed after the password_verify.
            $lastLoginData = $this->fetchLoginData(true);

            // Check if locked out again.
            $reset = time() >= $lastLoginData->lastLoginAttempt + self::LOCKOUT_DURATION;
            if ($lastLoginData->failedAttempts >= 5 && !$reset) {
                return LoginResult::Locked;
            }

            // If password was incorrect, increment failed attempts.
            if (!$correctPassword) {
                $newFailedAttempts = $lastLoginData->failedAttempts;
                if ($lastLoginData->failedAttempts > 0 && $reset) {
                    $newFailedAttempts = 0;
                }
                $this->updateFailedAttempts(++$newFailedAttempts);
                $this->pdo->commit();
                return LoginResult::IncorrectPassword;
            }
            $this->updateFailedAttempts(0);
            $this->pdo->commit();
            return LoginResult::Success;
        } finally {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
        }
    }

    private function fetchLoginData(bool $forUpdate = false): LoginData
    {
        $stmt = $this->query($forUpdate ? self::FETCH_LOGIN_ATTEMPTS_LOCKED : self::FETCH_LOGIN_ATTEMPTS);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!is_array($row)) {
            throw new RuntimeException('Login Data Not Found');
        }

        return new LoginData(
            failedAttempts: is_numeric($row['failed_attempts']) ? (int) $row['failed_attempts'] : 0,
            lastLoginAttempt: is_numeric($row['last_login_attempt']) ? (int) $row['last_login_attempt'] : 0,
        );
    }

    private function fetchPasswordHash(): string
    {
        $stmt = $this->query(self::FETCH_PASSWORD_HASH);
        $passwordHash = $stmt->fetchColumn();

        return is_string($passwordHash) ? $passwordHash : '';
    }

    private function updateFailedAttempts(int $failedAttempts): void
    {
        $stmt = $this->prepare(self::UPDATE_FAILED_ATTEMPTS);
        $stmt->bindValue(':failed_attempts', $failedAttempts, PDO::PARAM_INT);
        $stmt->execute();
    }
}
