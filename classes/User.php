<?php

class User
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Registers a new user in the database.
     */
    public function register(
        string $username,
        string $email,
        string $password,
        int $roleId
    ): bool {
        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $sql = "INSERT INTO users
                (username, email, password, role_id)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $username,
            $email,
            $hashedPassword,
            $roleId
        ]);
    }
        /**
     * Authenticates a user using email and password.
     */
    public function login(
        string $email,
        string $password
    ): ?array {

        $sql = "SELECT * FROM users WHERE email = ?";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify(
            $password,
            $user['password']
        )) {
            return $user;
        }

        return null;
    }
}
