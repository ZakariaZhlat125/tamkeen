<?php

namespace App\Support;

class TamkeenBrand
{
    public static function text(?string $value): string
    {
        return preg_replace_callback(
            '~(?:https?://|data:|(?<![\w/])(?:/|(?:public/)?(?:store|uploads|assets|images|storage|download)/))[^\s<>"\']+(*SKIP)(*F)|[\w.+-]+@[\w.-]+\.[a-z]{2,}(*SKIP)(*F)|(?<![\p{L}\p{N}])(التفاعل\s+الإيجاب[يى]|التفاعل\s+الايجاب[يى]|إيجابي للتدريب|ايجابي للتدريب|positive\s+interaction|ejaabi|ejabee|ejabi)(?![\p{L}\p{N}])~iu',
            static function (array $match): string {
                if (preg_match('/\p{Arabic}/u', $match[0])) {
                    return str_contains($match[0], 'للتدريب') ? 'تمكين للتدريب' : 'تمكين';
                }

                return 'Tamkeen';
            },
            $value ?? ''
        ) ?? ($value ?? '');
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
