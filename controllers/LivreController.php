
<?php
// controllers/LivreController.php

require_once __DIR__ . '/../models/Livre.php';

class LivreController
{
    private Livre $modele;

    public function __construct()
    {
        $this->modele = new Livre();
    }

    /** Afficher la liste des livres */
    public function liste(): void
    {
        $livres = $this->modele->getAll();

        $this->render('livres/liste', [
            'titrePage' => 'Catalogue',
            'livres' => $livres,
        ]);
    }

    /** Afficher le formulaire */
    public function formulaire(): void
    {
        $this->render('livres/formulaire', [
            'titrePage' => 'Ajouter un livre',
            'erreurs' => [],
            'old' => [
                'titre' => '',
                'auteur' => '',
                'annee' => '',
            ],
        ]);
    }

    /** Enregistrer un livre */
    public function enregistrer(): void
    {
        $titre = trim($_POST['titre'] ?? '');
        $auteur = trim($_POST['auteur'] ?? '');
        $annee = trim($_POST['annee'] ?? '');

        $erreurs = [];

        if ($titre === '') {
            $erreurs[] = 'Le titre est obligatoire.';
        }

        if ($auteur === '') {
            $erreurs[] = "L'auteur est obligatoire.";
        }

        if ($annee !== '' && !ctype_digit($annee)) {
            $erreurs[] = "L'année doit être un nombre.";
        }

        if ($erreurs) {
            $this->render('livres/formulaire', [
                'titrePage' => 'Ajouter un livre',
                'erreurs' => $erreurs,
                'old' => compact('titre', 'auteur', 'annee'),
            ]);
            return;
        }

        $this->modele->create(
            $titre,
            $auteur,
            $annee === '' ? null : (int) $annee
        );

        $this->redirect('liste');
    }

    /** Supprimer un livre */
    public function supprimer(): void
    {
        $id = (int) ($_POST['id'] ?? 0);

        if ($id > 0) {
            $this->modele->delete($id);
        }

        $this->redirect('liste');
    }

    // ---------- Outils internes ----------

    private function render(string $vue, array $donnees = []): void
    {
        extract($donnees);

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/' . $vue . '.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    private function redirect(string $action): void
    {
        header('Location: index.php?action=' . $action);
        exit;
    }
}
