<?php

namespace App\Support;

class TamkeenBrand
{
    private const LEGACY_NAME = 'ejaabi|ejabee|ejabi';

    public static function text(?string $value): string
    {
        return preg_replace_callback(
            '~(?:https?://|data:|(?<![\w/])(?:/|(?:public/)?(?:store|uploads|assets|images|storage|download)/))[^\s<>"\']+(*SKIP)(*F)|[\w.+-]+@[\w.-]+\.[a-z]{2,}(*SKIP)(*F)'
                . '|(?<![\p{L}\p{N}])(?:(?<arabicApp>[وبفل]?تطبيق)(?:[\s\p{Z}]|&nbsp;|&#160;|&#xA0;)+[إاأآ]يجاب[يى]'
                . '|(?:' . self::LEGACY_NAME . ')\s+(?<englishApp>(?:mobile\s+)?app(?:lication)?)'
                . '|(?<englishAppFirst>app(?:lication)?)\s+(?:' . self::LEGACY_NAME . ')'
                . '|التفاعل\s+الإيجاب[يى]|التفاعل\s+الايجاب[يى]|إيجابي للتدريب|ايجابي للتدريب|positive\s+interaction|' . self::LEGACY_NAME . ')(?![\p{L}\p{N}])~iu',
            static function (array $match): string {
                $app = ($match['arabicApp'] ?? '') ?: ($match['englishApp'] ?? '') ?: ($match['englishAppFirst'] ?? '');
                if ($app !== '') {
                    return $app;
                }

                if (preg_match('/\p{Arabic}/u', $match[0])) {
                    return str_contains($match[0], 'للتدريب') ? 'تمكين للتدريب' : 'تمكين';
                }

                return 'Tamkeen';
            },
            $value ?? ''
        ) ?? ($value ?? '');
    }

    public static function mobileAppSettings(array $settings): array
    {
        if (isset($settings['mobile_app_description'])) {
            $description = preg_replace_callback(
                '~\s(?:href|src|srcset)\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)~i',
                static fn (array $match): string => self::isLegacyAppUrl($match[0]) ? '' : $match[0],
                $settings['mobile_app_description']
            );
            $settings['mobile_app_description'] = self::text($description ?? $settings['mobile_app_description']);
        }

        if (self::isLegacyAppUrl($settings['mobile_app_hero_image'] ?? null)) {
            unset($settings['mobile_app_hero_image']);
        }

        foreach ($settings['mobile_app_buttons'] ?? [] as $key => $button) {
            if (self::isLegacyAppUrl($button['link'] ?? null)) {
                unset($settings['mobile_app_buttons'][$key]);
                continue;
            }

            if (isset($button['title'])) {
                $settings['mobile_app_buttons'][$key]['title'] = self::text($button['title']);
            }
            if (self::isLegacyAppUrl($button['icon'] ?? null)) {
                unset($settings['mobile_app_buttons'][$key]['icon']);
            }
        }

        return $settings;
    }

    private static function isLegacyAppUrl(?string $value): bool
    {
        $decoded = rawurldecode(html_entity_decode($value ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        return preg_match('~' . self::LEGACY_NAME . '|[إاأآ]يجاب[يى]~iu', $decoded) === 1;
    }

    public static function link(?string $url): ?string
    {
        if (!$url) {
            return null;
        }

        $parts = parse_url($url);
        if ($parts === false || (isset($parts['scheme']) && !in_array(strtolower($parts['scheme']), ['https', 'http'], true))) {
            return null;
        }

        $host = strtolower($parts['host'] ?? '');
        if (in_array($host, ['ejaabi.com', 'www.ejaabi.com', 'canada.ejaabi.com', 'egy.ejaabi.com', 'uae.ejaabi.com', 'ejaabi-online.com'], true)) {
            $path = $parts['path'] ?? '/';
            // Existing media can still be served by the original host during migration.
            if (!preg_match('~^/(?:public/)?(?:store|uploads|assets|image|images|storage|download)(?:/|$)~i', $path)) {
                return '/' . ltrim($path, '/')
                    . (isset($parts['query']) ? '?' . $parts['query'] : '')
                    . (isset($parts['fragment']) ? '#' . $parts['fragment'] : '');
            }
        }

        return $url;
    }

    public static function content(string $value): string
    {
        $value = preg_replace_callback(
            '~https?://[^\s<>"\x27)]+~i',
            static fn (array $match): string => self::link($match[0]) ?? $match[0],
            $value
        ) ?? $value;
        $value = preg_replace_callback(
            '~[\w.+-]+@(?:[a-z0-9-]+\.)?(?:ejaabi\.com|ejaabi-online\.com)\b~i',
            static fn (): string => config('brand.email'),
            $value
        ) ?? $value;

        return self::text($value);
    }
}
