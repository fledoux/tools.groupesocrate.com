<?php

namespace App\Services;

use Google\Client;
use Google\Service\Gmail;
use Google\Service\Gmail\SendAs;
use GuzzleHttp\Client as HttpClient;
use InvalidArgumentException;
use RuntimeException;

class GmailSignature
{
    public function deploy(string $email, string $html): string
    {
        if (trim($html) === '') {
            throw new InvalidArgumentException('La signature HTML est vide.');
        }

        $saved = $this->gmailFor($email)->users_settings_sendAs->patch(
            'me',
            $email,
            new SendAs(['signature' => $html]),
        );

        return (string) $saved->getSignature();
    }

    public function verify(string $email, string $savedHtml): bool
    {
        $stored = $this->gmailFor($email)->users_settings_sendAs->get('me', $email);

        return $savedHtml !== '' && $stored->getSignature() === $savedHtml;
    }

    private function gmailFor(string $email): Gmail
    {
        $domain = trim((string) config('services.google_workspace.domain'));

        if ($domain === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)
            || strcasecmp(substr(strrchr($email, '@'), 1), $domain) !== 0) {
            throw new InvalidArgumentException('L’adresse doit appartenir au domaine Google Workspace configuré.');
        }

        $path = (string) config('services.google_workspace.credentials_path');
        $resolvedPath = realpath($path);
        $projectPath = realpath(base_path());
        $publicPath = realpath(public_path());

        if ($path === '' || $resolvedPath === false || ! is_file($resolvedPath) || ! is_readable($resolvedPath)
            || str_starts_with($resolvedPath, $projectPath.DIRECTORY_SEPARATOR)
            || str_starts_with($resolvedPath, $publicPath.DIRECTORY_SEPARATOR)) {
            throw new RuntimeException('Le fichier du compte de service doit être accessible hors du dépôt et du répertoire public.');
        }

        $contents = file_get_contents($resolvedPath);

        if ($contents === false) {
            throw new RuntimeException('Le fichier du compte de service est illisible.');
        }

        $account = json_decode($contents, true, flags: JSON_THROW_ON_ERROR);

        if (($account['type'] ?? null) !== 'service_account') {
            throw new RuntimeException('La configuration Google Workspace doit désigner un compte de service.');
        }

        $client = new Client;
        $client->setHttpClient(new HttpClient(['connect_timeout' => 5, 'timeout' => 15]));
        $client->setAuthConfig($account);
        $client->setScopes([Gmail::GMAIL_SETTINGS_BASIC]);
        $client->setSubject($email);

        return new Gmail($client);
    }
}
