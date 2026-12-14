
<?php if (empty($livres)): ?>

    <p>Aucun livre pour le moment.</p>

<?php else: ?>

    <table>
        <tr>
            <th>Titre</th>
            <th>Auteur</th>
            <th>Année</th>
            <th></th>
        </tr>

        <?php foreach ($livres as $livre): ?>

            <tr>
                <td><?= htmlspecialchars($livre['titre']) ?></td>

                <td><?= htmlspecialchars($livre['auteur']) ?></td>

                <td><?= htmlspecialchars($livre['annee'] ?? '–') ?></td>

                <td>
                    <form method="post"
                          action="index.php?action=supprimer"
                          onsubmit="return confirm('Supprimer ce livre ?');">

                        <input type="hidden"
                               name="id"
                               value="<?= (int) $livre['id'] ?>">

                        <button type="submit">Supprimer</button>

                    </form>
                </td>
            </tr>

        <?php endforeach; ?>

    </table>

<?php endif; ?>
