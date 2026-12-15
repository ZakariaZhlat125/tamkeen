<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMXPath;

class PolicyPageContent
{
    private const COPYRIGHT = '/alaltzam-bhkok-almlky-alfkry';
    private const TRAINERS_PLAN = '/kht-tdryb-almdrbyn';
    private const TERMS = '/terms-and-conditions';

    private const SECTION_HEADINGS = [
        self::COPYRIGHT => [
            'Commitment to Respecting Intellectual Property and Copyright:',
        ],
        self::TRAINERS_PLAN => [
            'أولا: استخدام التقنية:',
            'ثانيا: تطوير المحتوى الإلكتروني:',
            'ثالثا: مهارات التدريب:',
            'First: Technology Utilization:',
            'Second: Electronic Content Development:',
            'Third: Training Skills:',
        ],
        self::TERMS => [
            'لمحة عن تمكين',
            'سياسة الإسترداد',
            'قواعد السلوك عبر الإنترنت',
            'حسابات المستخدمين والصلاحيات',
            'حقك في استخدام المحتوى الموجود على الموقع',
            'منشورات المستخدم',
            'الشهادات وما إلى ذلك',
            'العلامات التجارية',
            'التنازل عن الضمان / حدود المسؤوليات',
            'التعويض',
            'مزودوا الخدمة الخارجيين',
            'متفرقات',
            'Overview of Tamkeen',
            'Refund Policy',
            'Online Code of Conduct',
            'User Accounts and Permissions',
            'Your Right to Use Content on the Site',
            'User Publications',
            'Certificates, Etc.',
            'Trademarks',
            'Disclaimer and Limitation of Liability',
            'Disclaimer of Warranty / Limitation of Liability',
            'Indemnification:',
            'Third-Party Service Providers',
            'Miscellaneous',
        ],
    ];

    private const TERMS_SUBHEADINGS = [
        'Refund and Subscription Cancellation Policy',
        'User Postings Waiver:',
        'Links to Other Sites:',
        'Termination Rights; Course Discontinuation and Content:',
        'Entire Agreement:',
        'Waiver and Severability of Terms of Service:',
        'Choice of Law/Court:',
    ];

    public static function appliesTo(string $link): bool
    {
        return isset(self::SECTION_HEADINGS[$link]);
    }

    public static function format(string $content, string $link, string $pageTitle): string
    {
        if (trim($content) === '') {
            return $content;
        }

        $document = new DOMDocument();
        $loaded = $document->loadHTML(
            '<?xml encoding="UTF-8"><html><body>' . $content . '</body></html>',
            LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING
        );
        if (!$loaded) {
            return $content;
        }

        $xpath = new DOMXPath($document);
        $body = $document->getElementsByTagName('body')->item(0);

        foreach ($xpath->query('//body/div[contains(concat(" ", normalize-space(@class), " "), " contact_title ")]') as $title) {
            $storedTitle = self::normalizedText($title->textContent);
            if ($storedTitle === $pageTitle || ($link === self::TERMS && $storedTitle === 'الشروط والاحكام')) {
                $title->parentNode->removeChild($title);
            }
        }

        foreach ($xpath->query('//body//p | //body//h2') as $block) {
            $label = self::normalizedText($block->textContent);
            if ($label === '' && $xpath->query('.//*[self::img or self::video or self::iframe or self::svg or self::a]', $block)->length === 0) {
                $block->parentNode->removeChild($block);
                continue;
            }

            if ($block->tagName !== 'p') {
                continue;
            }

            if (in_array($label, self::SECTION_HEADINGS[$link], true)) {
                self::replaceTag($block, 'h2');
            } elseif (($link === self::COPYRIGHT && preg_match('/^[1-4]\. /', $label))
                || ($link === self::TERMS && in_array($label, self::TERMS_SUBHEADINGS, true))) {
                self::replaceTag($block, 'h3');
            } elseif (str_starts_with($block->getAttribute('class'), 'MsoListParagraph') && str_starts_with($label, '·')) {
                self::moveWordBulletToList($block, $xpath);
            } elseif ($link === self::TERMS
                && str_starts_with($label, 'سياسة استرداد الرسوم وإلغاء الاشتراك')
                && $xpath->query('./br', $block)->length > 0) {
                self::formatRefundSection($block);
            }
        }

        foreach ($xpath->query('//body//*[self::div or self::p or self::span or self::h2 or self::h3 or self::h4 or self::ul or self::ol or self::li or self::a]') as $element) {
            $element->removeAttribute('style');
            if (str_starts_with($element->getAttribute('class'), 'Mso')) {
                $element->removeAttribute('class');
            }
        }

        $result = '';
        foreach ($body->childNodes as $child) {
            $result .= $document->saveHTML($child);
        }

        return $result;
    }

    private static function normalizedText(string $text): string
    {
        return trim(preg_replace('/[\s\x{00a0}\x{200b}]+/u', ' ', $text));
    }

    private static function replaceTag(DOMElement $element, string $tag): DOMElement
    {
        $replacement = $element->ownerDocument->createElement($tag);
        foreach ($element->attributes as $attribute) {
            $replacement->setAttribute($attribute->name, $attribute->value);
        }
        while ($element->firstChild) {
            $replacement->appendChild($element->firstChild);
        }
        $element->parentNode->replaceChild($replacement, $element);

        return $replacement;
    }

    private static function moveWordBulletToList(DOMElement $paragraph, DOMXPath $xpath): void
    {
        $list = $paragraph->previousElementSibling;
        if (!$list || $list->tagName !== 'ul') {
            $list = $paragraph->ownerDocument->createElement('ul');
            $paragraph->parentNode->insertBefore($list, $paragraph);
        }

        foreach ($xpath->query('.//text()', $paragraph) as $textNode) {
            $text = preg_replace('/^[\s\x{00a0}·]+/u', '', $textNode->nodeValue);
            $textNode->nodeValue = $text;
            if ($text !== '') {
                break;
            }
        }

        $list->appendChild(self::replaceTag($paragraph, 'li'));
    }

    private static function formatRefundSection(DOMElement $block): void
    {
        $parts = [];
        $document = $block->ownerDocument;
        $part = $document->createElement('h3');
        foreach (iterator_to_array($block->childNodes) as $child) {
            if ($child->nodeName === 'br') {
                $parts[] = $part;
                $part = $document->createElement('p');
            } else {
                $part->appendChild($child);
            }
        }
        $parts[] = $part;

        foreach ($parts as $part) {
            if (self::normalizedText($part->textContent) !== '') {
                $block->parentNode->insertBefore($part, $block);
            }
        }
        $block->parentNode->removeChild($block);
    }
}
