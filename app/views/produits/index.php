<?php $gestionnaire = (int)($_SESSION['user']['id_role'] ?? 0) === 1; ?>

<div class="d-flex justify-content-between align-items-center mb-3">

    <h2>
        Produits
        <small class="text-muted fs-6">(<?= $total ?>)</small>
    </h2>

    <?php if ($gestionnaire): ?>
        <a href="<?= url('/produits/nouveau') ?>" class="btn btn-primary">
            + Nouveau produit
        </a>
    <?php endif; ?>

</div>

<?php if (!$produits): ?>

    <div class="alert alert-info">
        Aucun produit pour le moment.
    </div>

<?php else: ?>

    <table class="table table-striped bg-white">

        <thead>
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Catégorie</th>
                <th>Prix</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($produits as $p): ?>

                <tr>
                    <td><?= $p['id_produit'] ?></td>

                    <td><?= e($p['nom']) ?></td>

                    <td><?= e($p['categorie']) ?></td>

                    <td><?= e($p['prix_unitaire']) ?> Ar</td>

                    <td><?= e($p['quantite_stock']) ?></td>

                    <td class="text-end">

                        <a href="<?= url('/produits/' . $p['id_produit']) ?>"
                           class="btn btn-sm btn-outline-secondary">
                            Détail
                        </a>

                        <?php if ($gestionnaire): ?>

                            <a href="<?= url('/produits/' . $p['id_produit'] . '/modifier') ?>"
                               class="btn btn-sm btn-outline-primary">
                                Modifier
                            </a>

                            <form method="POST"
                                  action="<?= url('/produits/' . $p['id_produit'] . '/supprimer') ?>"
                                  class="d-inline"
                                  onsubmit="return confirm('Voulez-vous vraiment supprimer ce produit ?')">

                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    Supprimer
                                </button>

                            </form>

                        <?php endif; ?>

                    </td>
                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

<?php endif; ?>



<?php if ($totalPages > 1): ?>

    <nav aria-label="Pagination des produits">

        <ul class="pagination justify-content-center">

            <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">

                <a class="page-link"
                   href="<?= url('/produits?page=' . ($page - 1)) ?>">
                    Précédent
                </a>

            </li>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                <li class="page-item <?= $page == $i ? 'active' : '' ?>">

                    <a class="page-link"
                       href="<?= url('/produits?page=' . $i) ?>">
                        <?= $i ?>
                    </a>

                </li>

            <?php endfor; ?>

            <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">

                <a class="page-link"
                   href="<?= url('/produits?page=' . ($page + 1)) ?>">
                    Suivant
                </a>

            </li>

        </ul>

    </nav>

<?php endif; ?>