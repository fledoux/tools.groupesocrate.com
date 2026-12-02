<?php

namespace App\Services;

use Google\Service\Directory;
use Google\Service\Directory\User;
use RuntimeException;

class GoogleWorkspaceDirectory
{
    public function __construct(private GoogleWorkspaceClient $workspace) {}

    /**
     * @param  array<string, string|null>  $details
     */
    public function update(string $email, array $details): bool
    {
        $fields = array_filter(
            array_intersect_key($details, array_flip(['first_name', 'last_name', 'role', 'phone', 'address'])),
            fn (?string $value): bool => filled($value),
        );

        if ($fields === []) {
            return false;
        }

        $this->workspace->validateTarget($email);
        $admin = trim((string) config('services.google_workspace.directory_admin'));

        if (! filter_var($admin, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Le compte administrateur délégué de l’annuaire doit être configuré.');
        }

        $directory = new Directory($this->workspace->forSubject($admin, Directory::ADMIN_DIRECTORY_USER));
        $profile = $directory->users->get($email, ['projection' => 'full', 'viewType' => 'admin_view']);
        $id = $profile->getId();

        if (! filled($id) || strcasecmp((string) $profile->getPrimaryEmail(), $email) !== 0) {
            throw new RuntimeException('L’adresse saisie ne correspond pas à l’adresse principale de la fiche.');
        }

        $changes = [];

        if (isset($fields['first_name']) || isset($fields['last_name'])) {
            $currentName = $profile->getName();
            $changes['name'] = [
                'givenName' => $fields['first_name'] ?? $currentName?->getGivenName(),
                'familyName' => $fields['last_name'] ?? $currentName?->getFamilyName(),
            ];
        }

        if (isset($fields['role'])) {
            $organizations = (array) $profile->getOrganizations();
            $index = $this->workEntryIndex($organizations);
            $organizations[$index] = array_replace($organizations[$index] ?? ['type' => 'work'], ['title' => $fields['role']]);
            $changes['organizations'] = array_values($organizations);
        }

        if (isset($fields['phone'])) {
            $phones = (array) $profile->getPhones();
            $index = $this->workEntryIndex($phones, ['work', 'work_mobile']);
            $phones[$index] = array_replace($phones[$index] ?? ['type' => 'work'], ['value' => $fields['phone']]);
            $changes['phones'] = array_values($phones);
        }

        if (isset($fields['address'])) {
            $addresses = (array) $profile->getAddresses();
            $index = $this->workEntryIndex($addresses);
            $addresses[$index] = array_intersect_key($addresses[$index] ?? ['type' => 'work'], ['type' => true, 'primary' => true])
                + ['formatted' => $fields['address']];
            $changes['addresses'] = array_values($addresses);
        }

        $directory->users->update($id, new User($changes));

        return true;
    }

    /**
     * @param  list<array<string, mixed>>  $entries
     * @param  list<string>  $types
     */
    private function workEntryIndex(array $entries, array $types = ['work']): int
    {
        $matches = array_filter($entries, fn (array $entry): bool => in_array($entry['type'] ?? null, $types, true));

        if ($matches === []) {
            return count($entries);
        }

        if (count($matches) === 1) {
            return array_key_first($matches);
        }

        $primary = array_filter($matches, fn (array $entry): bool => ($entry['primary'] ?? false) === true);

        if (count($primary) === 1) {
            return array_key_first($primary);
        }

        throw new RuntimeException('Plusieurs entrées professionnelles correspondent sur la fiche.');
    }
}
