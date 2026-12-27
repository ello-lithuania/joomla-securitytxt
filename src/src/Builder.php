<?php

/**
 * @package     Security.txt
 *
 * @copyright   (C) 2026 Justas Arbatauskis
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace KokybiskaSvetaine\Plugin\System\SecurityTxt;

\defined('_JEXEC') or die;

/**
 * Checks the settings and builds the file described in RFC 9116.
 */
final class Builder
{
    /** Setting name => field name in the file, for settings with one https address per line. */
    private const URL_FIELDS = [
        'canonical'       => 'Canonical',
        'policy'          => 'Policy',
        'encryption'      => 'Encryption',
        'acknowledgments' => 'Acknowledgments',
        'hiring'          => 'Hiring',
    ];

    /**
     * @param   array                    $data  The settings.
     * @param   \DateTimeImmutable|null  $now   The current time, for tests.
     *
     * @return  string|null  The file, or null while there is no valid contact or the expiry date is missing or past.
     */
    public static function build(array $data, ?\DateTimeImmutable $now = null): ?string
    {
        $contacts = array_filter(self::lines($data['contact'] ?? ''), [self::class, 'isContact']);
        $expires  = trim((string) ($data['expires'] ?? ''));

        if (!$contacts || !self::isFuture($expires, $now)) {
            return null;
        }

        $out = [];

        foreach ($contacts as $contact) {
            $out[] = 'Contact: ' . $contact;
        }

        $out[] = 'Expires: ' . $expires . 'T23:59:59Z';

        foreach (self::URL_FIELDS as $field => $name) {
            foreach (array_filter(self::lines($data[$field] ?? ''), [self::class, 'isHttps']) as $url) {
                $out[] = $name . ': ' . $url;
            }
        }

        $languages = trim((string) ($data['languages'] ?? ''));

        if ($languages !== '' && self::isLanguages($languages)) {
            $out[] = 'Preferred-Languages: ' . preg_replace('/\s*,\s*/', ', ', $languages);
        }

        return implode("\n", $out) . "\n";
    }

    /** @return string[] The lines that are not empty, trimmed. */
    public static function lines($value): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $value)), 'strlen'));
    }

    public static function isFuture(string $date, ?\DateTimeImmutable $now = null): bool
    {
        $utc    = new \DateTimeZone('UTC');
        $parsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $date, $utc);

        if (!$parsed || $parsed->format('Y-m-d') !== $date) {
            return false;
        }

        return $parsed->setTime(23, 59, 59) > ($now ?? new \DateTimeImmutable('now', $utc));
    }

    public static function isHttps(string $value): bool
    {
        return stripos($value, 'https://') === 0 && filter_var($value, FILTER_VALIDATE_URL) !== false;
    }

    public static function isContact(string $value): bool
    {
        if (preg_match('/\s/', $value)) {
            return false;
        }

        if (stripos($value, 'mailto:') === 0) {
            return filter_var(substr($value, 7), FILTER_VALIDATE_EMAIL) !== false;
        }

        if (stripos($value, 'tel:') === 0) {
            return (bool) preg_match('/^tel:\+?[0-9().-]{3,}$/i', $value);
        }

        return self::isHttps($value);
    }

    public static function isLanguages(string $value): bool
    {
        return (bool) preg_match('/^[a-z]{2,3}(-[a-z0-9]+)*([ \t]*,[ \t]*[a-z]{2,3}(-[a-z0-9]+)*)*$/iD', $value);
    }
}
