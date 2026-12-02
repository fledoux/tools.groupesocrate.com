<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Signature Gmail</title>
    @include('partials.color-mode')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
          integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    @include('partials.font-awesome')
</head>
<body class="bg-body-tertiary">
    @include('partials.navigation')

    <main class="container py-5">
        <h1 class="h2 mb-4">Signature Gmail</h1>
        <div class="row g-4 align-items-start">
            <div class="col-lg-8">
                <form id="signature-form" class="card shadow-sm" method="post"
                      action="{{ route('gmail-signatures.preview') }}"
                      data-profile-url="{{ route('gmail-signatures.profile') }}"
                      data-deploy-url="{{ route('gmail-signatures.deploy') }}">
                    @csrf
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label class="form-label" for="first-name">Prénom <span class="text-danger" aria-hidden="true">*</span></label>
                                <input class="form-control" id="first-name" name="first_name" autocomplete="given-name" value="{{ $profile->first_name }}" required>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="last-name">Nom <span class="text-danger" aria-hidden="true">*</span></label>
                                <input class="form-control" id="last-name" name="last_name" autocomplete="family-name" value="{{ $profile->last_name }}" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="role">Fonction <span class="text-danger" aria-hidden="true">*</span></label>
                                <input class="form-control" id="role" name="role" autocomplete="organization-title" value="{{ $profile->role }}" required>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="email">Adresse e-mail</label>
                                <input type="email" class="form-control bg-body-secondary text-body-secondary"
                                       id="email" value="{{ $profile->email }}" aria-describedby="email-help" readonly>
                                <div id="email-help" class="form-text">Adresse de ton compte Google Workspace.</div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="phone">Téléphone <span class="text-danger" aria-hidden="true">*</span></label>
                                <input type="tel" class="form-control" id="phone" name="phone" autocomplete="tel"
                                       pattern="\+33 [1-9]( [0-9]{2}){4}" placeholder="+33 6 61 47 80 68"
                                       aria-describedby="phone-help" value="{{ $profile->phone }}" required>
                                <div id="phone-help" class="form-text">Format attendu : +33 X XX XX XX XX</div>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="address">Adresse postale <span class="text-danger" aria-hidden="true">*</span></label>
                                <input type="text" class="form-control" id="address" name="address" autocomplete="street-address"
                                       value="{{ str_replace(["\r\n", "\r", "\n"], ' ', $profile->address ?? '52 rue Montmartre - 75002 Paris') }}" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="template">Gabarit <span class="text-danger" aria-hidden="true">*</span></label>
                                <select class="form-select" id="template" name="template" required>
                                    <option value="">Choisir un gabarit</option>
                                    @foreach ($templates as $template)
                                        <option value="{{ $template }}" @selected($profile->signature_template === $template)>{{ str($template)->replace(['-', '_'], ' ')->headline() }}</option>
                                    @endforeach
                                </select>
                                @if ($templates === [])
                                    <div class="form-text">Aucun gabarit disponible.</div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="card-footer p-4">
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn btn-outline-primary" id="save-profile-button" type="button">
                                <i class="far fa-square-1 me-1" aria-hidden="true"></i>
                                <span class="visually-hidden">Étape 1.</span>
                                Enregistrer mon profil
                            </button>
                            <button class="btn btn-outline-primary" id="preview-button" type="submit">
                                <i class="far fa-square-2 me-1" aria-hidden="true"></i>
                                <span class="visually-hidden">Étape 2.</span>
                                Prévisualiser
                            </button>
                            <button class="btn btn-primary" id="deploy-button" type="button">
                                <i class="far fa-square-3 me-1" aria-hidden="true"></i>
                                <span class="visually-hidden">Étape 3.</span>
                                Déployer dans Gmail
                            </button>
                            <button class="btn btn-outline-secondary" id="copy-button" type="button" disabled><i class="far fa-copy me-1" aria-hidden="true"></i> Copier le HTML</button>
                        </div>
                        <p class="alert alert-info py-2 mt-3 mb-0">
                            <strong>Copier le HTML</strong> sert à récupérer le code pour un autre usage.
                            Pour installer ta signature directement dans Gmail, clique sur <strong>Déployer dans Gmail</strong>.
                        </p>
                        <div id="signature-status" class="mt-3 mb-0" role="status" hidden></div>
                        <iframe id="signature-preview" class="mt-3 w-100 rounded border bg-white"
                                height="220" title="Prévisualisation de la signature" sandbox hidden></iframe>
                        <div id="signature-source" class="mt-3" hidden>
                            <label class="form-label" for="signature-html">Code HTML</label>
                            <textarea class="form-control font-monospace" id="signature-html" rows="6" readonly></textarea>
                        </div>
                    </div>
                </form>
                <p class="small text-danger mt-2 mb-0">* Champ obligatoire</p>
            </div>
            <aside class="col-lg-4" aria-labelledby="signature-guide">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h2 class="h5 mb-3" id="signature-guide">Comment utiliser ta signature</h2>
                        <ol class="ps-3 mb-3">
                            <li class="mb-2">Renseigne tes coordonnées, choisis un gabarit et clique sur <strong>Prévisualiser</strong>.</li>
                            <li class="mb-2">Si le rendu te convient, clique sur <strong>Déployer dans Gmail</strong> et attends la confirmation.</li>
                            <li class="mb-2">Pour l’ajouter automatiquement, choisis ta signature par défaut dans
                                <a href="https://mail.google.com/mail/#settings/general" target="_blank" rel="noopener noreferrer">Paramètres → Voir tous les paramètres → Général → Signature</a>,
                                puis clique sur <strong>Enregistrer les modifications</strong>.
                            </li>
                            <li>Ouvre un <strong>nouveau message</strong> dans Gmail pour vérifier la signature. Si besoin, choisis-la via l’icône du stylo.</li>
                        </ol>
                        <a class="btn btn-outline-primary d-inline-flex align-items-center gap-2" href="https://mail.google.com/">
                            <img src="https://ssl.gstatic.com/ui/v1/icons/mail/rfr/gmail.ico" width="18" height="18" alt="">
                            Ouvrir Gmail
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
            integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script>
        const form = $('#signature-form');
        const profileFields = form.find('input[name]:not([type=hidden], [type=checkbox]), textarea[name], select');
        const preview = $('#signature-preview');
        const status = $('#signature-status');
        const copyButton = $('#copy-button');
        const source = $('#signature-source');
        const sourceField = $('#signature-html');
        const requestButtons = $('#save-profile-button, #preview-button, #deploy-button');
        let signatureHtml = '';

        function showStatus(message, style) {
            status.attr('class', 'alert alert-' + style + ' mt-3 mb-0').text(message).prop('hidden', false);
        }

        profileFields.on('input change', function () {
            signatureHtml = '';
            preview.removeAttr('srcdoc').prop('hidden', true);
            source.prop('hidden', true);
            sourceField.val('');
            copyButton.prop('disabled', true);
        });

        function sendSignature(action) {
            const operations = {
                profile: [form.attr('data-profile-url'), 'Enregistrement du profil…'],
                preview: [form.attr('action'), 'Génération du HTML…'],
                deploy: [form.attr('data-deploy-url'), 'Déploiement dans Gmail…']
            };
            const [url, pending] = operations[action];
            const submittedFields = form.serialize();
            requestButtons.prop('disabled', true);
            showStatus(pending, 'secondary');

            $.ajax({
                url: url,
                method: 'POST',
                data: submittedFields,
                dataType: 'json'
            }).done(function (result) {
                if (action !== 'preview') {
                    showStatus(result.message, action === 'profile' || (result.verified && result.directory_updated !== false) ? 'success' : 'warning');
                    return;
                }

                if (submittedFields !== form.serialize()) {
                    status.prop('hidden', true);
                    return;
                }

                signatureHtml = result.html;
                preview.attr('srcdoc', signatureHtml).prop('hidden', false);
                copyButton.prop('disabled', false);
                status.prop('hidden', true);
            }).fail(function (response) {
                const errors = response.responseJSON?.errors;
                const message = Object.values(errors ?? {}).flat().join(' ')
                    || response.responseJSON?.message || 'L’opération a échoué.';
                showStatus(message, 'danger');
            }).always(function () {
                requestButtons.prop('disabled', false);
            });
        }

        form.on('submit', function (event) {
            event.preventDefault();
            sendSignature('preview');
        });

        $('#save-profile-button').on('click', function () {
            if (form[0].reportValidity()) {
                sendSignature('profile');
            }
        });

        $('#deploy-button').on('click', function () {
            const email = $('#email')[0];

            const action = 'Remplacer la signature Gmail et mettre à jour la fiche Google Workspace de ';

            if (form[0].reportValidity() && window.confirm(action + email.value + ' ?')) {
                sendSignature('deploy');
            }
        });

        copyButton.on('click', async function () {
            if (!signatureHtml) {
                return;
            }

            try {
                await navigator.clipboard.writeText(signatureHtml);
                showStatus('Code HTML copié.', 'success');
            } catch {
                source.prop('hidden', false);
                sourceField.val(signatureHtml).trigger('focus').trigger('select');
            }
        });
    </script>
</body>
</html>
