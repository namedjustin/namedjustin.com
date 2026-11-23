<?php

namespace NamedJustin\Models;

use NamedJustin\Enums\LoginResult;
use PDO;

class LoginModel
{
    private const LOCKOUT_DURATION = 15 * 60;

    public function __construct(
        private PDO $db
    ) {}

    public function verifyCredentials(string $inputPassword): LoginResult
    {
        // Get login data.
        $lastLoginData = $this->getLastLoginData();

        // Check if currently locked out.
        $reset = time() >= $lastLoginData['last_login_attempt'] + self::LOCKOUT_DURATION;
        if ($lastLoginData['failed_attempts'] >= 5 && !$reset) {
            return LoginResult::Locked;
        }

        // Not locked out. Verify password.
        $passwordHash = $this->getPasswordHash();
        $correctPassword = password_verify($inputPassword, $passwordHash);

        // Start database transaction.
        $this->db->beginTransaction();
        try {
            // Refresh lastLoginData. It could have changed after the password_verify.
            $lastLoginData = $this->getLastLoginData(true);

            // Check if locked out again.
            $reset = time() >= $lastLoginData['last_login_attempt'] + self::LOCKOUT_DURATION;
            if ($lastLoginData['failed_attempts'] >= 5 && !$reset) {
                return LoginResult::Locked;
            }
            
            // If password was incorrect, increment failed attempts.
            if (!$correctPassword) {
                if ($lastLoginData['failed_attempts'] > 0 && $reset) {
                    $lastLoginData['failed_attempts'] = 0;
                } 
                $this->setFailedAttempts(++$lastLoginData['failed_attempts']);
                $this->db->commit();
                return LoginResult::IncorrectPassword;
            }
            $this->setFailedAttempts(0);
            $this->db->commit();
            return LoginResult::Success;
        } finally {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
        }
    }

    private function getLastLoginData(bool $forUpdate = false): array
    {
        $stmt = $this->db->query("
            SELECT failed_attempts, last_login_attempt
            FROM login_attempts
            WHERE id = 1
        " . ($forUpdate ? "FOR UPDATE" : ""));

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $result['failed_attempts'] = (int)$result['failed_attempts'];
        $result['last_login_attempt'] = (int)$result['last_login_attempt'];

        return $result;
    }

    private function getPasswordHash(): string
    {
        $stmt = $this->db->query("
            SELECT password_hash
            FROM admin_credentials
            LIMIT 1
        ");

        $passwordHash = $stmt->fetchColumn();

        return $passwordHash ?: '';
    }

    private function setFailedAttempts(int $failedAttempts): void
    {
        $stmt = $this->db->prepare('
            UPDATE login_attempts
            SET
                failed_attempts = :failed_attempts,
                last_login_attempt = UNIX_TIMESTAMP()
            WHERE id = 1
        ');

        $stmt->bindValue(':failed_attempts', $failedAttempts, PDO::PARAM_INT);
        $stmt->execute();
    }
}
