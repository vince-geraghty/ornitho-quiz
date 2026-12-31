<?php
require_once __DIR__ . '/../../core/Database.php';
class StatModel {

    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function enregistrerQuiz(int $utilisateurId, string $code, string $region, int $score, int $nbQuestions): void {
        $stmt = $this->db->prepare("INSERT INTO parties (utilisateur_id, jeu_id, region, score, nb_questions) VALUES (:utilisateur_id, (SELECT id FROM jeux WHERE code = :code), :region, :score, :nb_questions)");
        $stmt->bindValue(':utilisateur_id', $utilisateurId, PDO::PARAM_INT);
        $stmt->bindValue(':code', $code, PDO::PARAM_STR);
        $stmt->bindValue(':region', $region, PDO::PARAM_STR);
        $stmt->bindValue(':score', $score, PDO::PARAM_INT);
        $stmt->bindValue(':nb_questions', $nbQuestions, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function findByUtilisateurId(int $utilisateurId): ?array{
        return null;
    }

    public function supprimerStats(int $id): bool{
        return false;
    }
}
