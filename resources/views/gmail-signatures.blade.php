<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Signatures Gmail</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="bg-body-tertiary">
    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-7">
                <h1 class="h2 mb-4">Signatures Gmail</h1>

                <form id="signature-form" class="card shadow-sm" method="post" enctype="multipart/form-data">
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label class="form-label" for="first-name">Prénom</label>
                                <input class="form-control" id="first-name" name="first_name" autocomplete="given-name">
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="last-name">Nom</label>
                                <input class="form-control" id="last-name" name="last_name" autocomplete="family-name">
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="role">Fonction</label>
                                <input class="form-control" id="role" name="role" autocomplete="organization-title">
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="email">Adresse e-mail</label>
                                <input type="email" class="form-control" id="email" name="email" autocomplete="email">
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="phone">Téléphone</label>
                                <input type="tel" class="form-control" id="phone" name="phone" autocomplete="tel">
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="address">Adresse postale</label>
                                <textarea class="form-control" id="address" name="address" rows="2" autocomplete="street-address"></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="logo">Logo</label>
                                <select class="form-select" id="logo" name="logo">
                                    <option value="">Aucun logo</option>
                                    @foreach ($logos as $logo)
                                        <option value="{{ $logo }}">{{ $logo }}</option>
                                    @endforeach
                                    <option value="import">Importer un fichier local</option>
                                </select>
                                <div class="mt-2" id="logo-upload" hidden>
                                    <label class="visually-hidden" for="logo-file">Fichier du logo</label>
                                    <input type="file" class="form-control" id="logo-file" name="logo_file"
                                           accept="image/png,image/jpeg,image/gif" aria-describedby="logo-status" disabled>
                                    <div class="form-text" id="logo-status" role="status">PNG, JPEG ou GIF.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer p-4">
                        <p class="text-body-secondary mb-3">La prévisualisation, la copie et le déploiement seront disponibles après validation du modèle.</p>
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn btn-outline-secondary" type="button" disabled>Prévisualiser</button>
                            <button class="btn btn-outline-secondary" type="button" disabled>Copier le HTML</button>
                            <button class="btn btn-primary" type="button" disabled>Déployer dans Gmail</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
            integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script>
        const form = $('#signature-form');
        const draftFields = form.find('input:not([type=file]), textarea, select');
        const draftKey = 'gmail-signature-draft';
        const logoChoice = $('#logo');
        const logoFile = $('#logo-file');

        function updateLogoUpload() {
            const importing = logoChoice.val() === 'import';
            $('#logo-upload').prop('hidden', !importing);
            logoFile.prop('disabled', !importing);
        }

        function saveDraft() {
            const draft = {};
            draftFields.each(function () {
                draft[this.name] = this.value;
            });

            try {
                sessionStorage.setItem(draftKey, JSON.stringify(draft));
            } catch {
                // Les champs restent disponibles sur la page si le stockage est bloqué.
            }
        }

        try {
            const draft = JSON.parse(sessionStorage.getItem(draftKey));
            draftFields.each(function () {
                const value = draft?.[this.name];
                if (typeof value === 'string' && (this !== logoChoice[0] || [...this.options].some(option => option.value === value))) {
                    this.value = value;
                }
            });
        } catch {
            // Une saisie peut continuer sans brouillon enregistré.
        }

        updateLogoUpload();
        logoChoice.on('change', updateLogoUpload);
        draftFields.on('input change', saveDraft);

        form.on('submit', function (event) {
            event.preventDefault();
            saveDraft();
        });

        logoFile.on('change', function () {
            const file = this.files[0];
            const status = $('#logo-status');

            if (!file) {
                status.text('PNG, JPEG ou GIF.');
                return;
            }

            if (!['image/png', 'image/jpeg', 'image/gif'].includes(file.type)) {
                this.value = '';
                status.text('Choisis un fichier PNG, JPEG ou GIF.');
                return;
            }

            status.text('Fichier sélectionné localement.');
        });
    </script>
</body>
</html>
