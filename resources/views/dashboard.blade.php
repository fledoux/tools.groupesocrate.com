<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tableau de bord · Outils Groupe Socrate</title>
    @include('partials.color-mode')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
          integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    @include('partials.font-awesome')
</head>
<body class="bg-body-tertiary">
    @include('partials.navigation')

    <main class="container py-5">
        <h1 class="h2 mb-4">Tableau de bord</h1>
        <div class="alert alert-primary d-flex align-items-center mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="flex-shrink-0 me-2" width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"/>
            </svg>
            <p class="mb-0">Retrouve ici les applications/outils qui facilitent le quotidien des équipes du Groupe Socrate.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <section class="card rounded-4">
                    <div class="card-body p-4">
                        <h2 class="h5 d-flex align-items-center gap-2">
                            <img src="https://ssl.gstatic.com/ui/v1/icons/mail/rfr/gmail.ico" width="20" height="20" alt="">
                            Signature Gmail
                        </h2>
                        <p class="text-body-secondary">Prépare et déploie ta signature professionnelle.</p>
                        <a class="btn btn-primary" href="{{ route('gmail-signatures') }}">Outil de signature</a>
                    </div>
                </section>
            </div>
        </div>
    </main>
</body>
</html>
