    </div><!-- /.container -->
</main>

<footer class="footer-trail">
    <div class="topo-divider" aria-hidden="true"></div>
    <div class="container py-4">
        <div class="row gy-3 align-items-center">
            <div class="col-md-6">
                <span class="footer-brand">
                    <i class="bi bi-signpost-split-fill"></i> <?= e(APP_NAME) ?>
                </span>
                <p class="mb-0 small footer-tagline">Repérez, partagez et retrouvez vos plus beaux sentiers.</p>
            </div>
            <div class="col-md-6 text-md-end small footer-meta">
                © <?= date('Y') ?> <?= e(APP_NAME) ?> — Fait avec
                <i class="bi bi-tree-fill"></i> pour les amoureux de nature.
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Script personnalisé : recherche live, modal de suppression, validation, aperçu photo -->
<script src="assets/js/app.js"></script>

</body>
</html>
