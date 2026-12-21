<?php
class StatModel {

    // Statistiques de quiz : coquille vide entre deux stockages.
    // MongoDB est retiré ; la version SQL remplira ces méthodes.
    // Les appelants (QuizController, UserController) ne changent pas :
    // rien n'est enregistré, le profil affiche un message d'attente.

    public function enregistrerQuiz(int $utilisateurId, string $jeu, int $score, int $nbQuestions): void {

    }

    public function findByUtilisateurId(int $utilisateurId): ?array{
        return null;
    }

    public function supprimerStats(int $id): bool{
        return false;
    }
}
