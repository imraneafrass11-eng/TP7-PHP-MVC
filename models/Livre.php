
<?php
// models/Livre.php

require_once __DIR__ . '/../config/Database.php';

class Livre
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    /** Retourne tous les livres */
    public function getAll(): array
    {
        $sql = 'SELECT id, titre, auteur, annee FROM livre ORDER BY id DESC';

        return $this->pdo->query($sql)->fetchAll();
    }

    /** Retourne un livre par son ID */
    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM livre WHERE id = :id'
        );

        $stmt->execute(['id' => $id]);

        $livre = $stmt->fetch();

        return $livre ?: null;
    }

    /** Ajoute un livre */
    public function create(string $titre, string $auteur, ?int $annee): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO livre (titre, auteur, annee)
             VALUES (:titre, :auteur, :annee)'
        );

        $stmt->execute([
            'titre' => $titre,
            'auteur' => $auteur,
            'annee' => $annee,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    /** Supprime un livre */
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare(
            'DELETE FROM livre WHERE id = :id'
        );

        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}
