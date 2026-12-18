<?php

namespace App\Support;

use League\CommonMark\GithubFlavoredMarkdownConverter;

/**
 * Turns admin-entered body text (plain text or light Markdown such as
 * "## Heading", "**bold**", "1. step", "- item") into structured sections
 * so detail pages read as designed content instead of one long paragraph.
 */
class RichText
{
    /** Render a markdown fragment to safe HTML. Raw HTML in the source is stripped. */
    public static function html(?string $markdown): string
    {
        $markdown = trim((string) $markdown);
        if ($markdown === '') {
            return '';
        }

        // Legacy content written as HTML (e.g. from a rich-text editor): keep it, but only safe tags.
        if (preg_match('/<(p|h[1-6]|ul|ol|li|div|br|strong|em|blockquote|table)\b/i', $markdown)) {
            return self::sanitizeHtml($markdown);
        }

        $converter = new GithubFlavoredMarkdownConverter([
            'html_input'         => 'strip',
            'allow_unsafe_links' => false,
            'renderer'           => ['soft_break' => "<br>\n"],
        ]);

        return (string) $converter->convert($markdown);
    }

    /** Short plain text (like a summary) where **word** means bold. Everything else is escaped. */
    public static function inlineBold(?string $text): \Illuminate\Support\HtmlString
    {
        $safe = e((string) $text);
        $safe = preg_replace('/\*\*\s*(.+?)\s*\*\*/su', '<strong>$1</strong>', $safe);

        return new \Illuminate\Support\HtmlString($safe);
    }

    /** Section titles that admins often type as a plain line, without the "## " in front. */
    private const PLAIN_HEADINGS = [
        'what we offer', 'our approach', 'our process', 'how we work', 'what you get', 'who we work with',
        'what it includes', 'key features', 'features', 'highlights', 'benefits', 'use cases', 'how it works',
        'services you can enquire about', 'how to apply', 'what happens next',
        'was wir anbieten', 'unser angebot', 'unser ansatz', 'unsere vorgehensweise',
        'ما نقدمه', 'ماذا نقدم', 'نهجنا', 'منهجنا',
    ];

    /** Headings whose following lines are a bullet list, one item per line. */
    private const LIST_HEADINGS = [
        'what we offer', 'what you get', 'what it includes', 'key features', 'features', 'highlights', 'benefits', 'use cases',
        'services you can enquire about', 'was wir anbieten', 'unser angebot', 'ما نقدمه', 'ماذا نقدم',
    ];

    /** Headings whose following lines are numbered steps. */
    private const STEP_HEADINGS = ['how to apply', 'how it works'];

    /**
     * Add the missing Markdown to plain text: known heading lines become "## Heading" and the lines
     * under a list or steps heading become bullets or numbers. A blank line after the items ends the list.
     * Text that already has "##" headings or is HTML is not touched.
     */
    private static function addPlainHeadings(string $markdown): string
    {
        if (preg_match('/^##\s|<(p|h[1-6]|ul|ol|li|div|br)\b/mi', $markdown)) {
            return $markdown;
        }

        $out = [];
        $mode = null;   // null | 'list' | 'steps'
        $count = 0;     // items written under the current heading
        foreach (explode("\n", $markdown) as $line) {
            $text = trim($line);
            $title = rtrim(trim($text, '*'), ': ?');
            $key = mb_strtolower($title);

            if (in_array($key, self::PLAIN_HEADINGS, true)) {
                array_push($out, '', '## ' . rtrim(trim($text, '*'), ': '), '');
                $mode = in_array($key, self::STEP_HEADINGS, true) ? 'steps' : (in_array($key, self::LIST_HEADINGS, true) ? 'list' : null);
                $count = 0;
                continue;
            }

            if ($mode !== null && $text === '' && $count > 0) {
                $mode = null; // a blank line after the items: what follows is normal text
            } elseif ($mode !== null && $text !== '' && ! preg_match('/^([-*+]|\d+[.)])\s/', $text)) {
                $count++;
                $line = ($mode === 'steps' ? $count . '. ' : '- ') . preg_replace('/^[•·●]\s*/u', '', $text);
            }
            $out[] = $line;
        }

        return implode("\n", $out);
    }

    /**
     * Split a body into an optional lead plus "##" sections.
     *
     * @return array{lead: string, sections: array<int, array{title: string, kind: string, html: string}>}
     */
    public static function sections(?string $markdown): array
    {
        $markdown = str_replace(["\r\n", "\r"], "\n", trim((string) $markdown));
        $lead = '';
        $sections = [];

        if ($markdown === '') {
            return ['lead' => '', 'sections' => []];
        }

        $markdown = self::addPlainHeadings($markdown);

        // Only "###" headings used: treat them as section headings, so lists under them get styled too.
        if (! preg_match('/^##\s/m', $markdown)) {
            $markdown = preg_replace('/^###(?=\s)/m', '##', $markdown);
        }

        $parts = preg_split('/^##\s+(.+?)\s*$/m', $markdown, -1, PREG_SPLIT_DELIM_CAPTURE);

        // $parts = [preamble, title1, body1, title2, body2, ...]
        $lead = self::html($parts[0] ?? '');

        for ($i = 1; $i < count($parts); $i += 2) {
            $title = trim(preg_replace('/[*_`#]/', '', $parts[$i]));
            $bodyMd = $parts[$i + 1] ?? '';
            $html = self::html($bodyMd);

            $kind = 'text';
            if (preg_match('/^\s*(\d+[.)]\s)/m', $bodyMd)) {
                $kind = 'steps';
            } elseif (preg_match('/^\s*[-*+]\s/m', $bodyMd)) {
                $kind = 'list';
            }

            $sections[] = ['title' => $title, 'kind' => $kind, 'html' => $html];
        }

        return ['lead' => $lead, 'sections' => $sections];
    }

    /**
     * Turn paragraphs that are just "Label: https://link" (one per line) into proper action buttons,
     * so plain URLs in admin-written copy ("Book a call: https://...") read as designed calls to action.
     * Paragraphs that contain anything else are left untouched.
     */
    public static function actionLinks(string $html): string
    {
        $arrow = '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>';
        $line  = '/^\s*([^<>:]{3,140}?):\s*<a\s[^>]*href="(https?:\/\/[^"]+)"[^>]*>[^<]*<\/a>\s*$/iu';

        return (string) preg_replace_callback('/<p>(.*?)<\/p>/isu', function ($m) use ($line, $arrow) {
            $parts = preg_split('/<br\s*\/?>\s*/iu', trim($m[1]));
            $links = [];
            foreach ($parts as $part) {
                if (trim($part) === '') {
                    continue;
                }
                if (!preg_match($line, $part, $mm)) {
                    return $m[0];
                }
                $links[] = [trim($mm[1]), html_entity_decode($mm[2], ENT_QUOTES)];
            }
            if (!$links) {
                return $m[0];
            }
            $out = '<div class="hopn-doc-actions">';
            foreach ($links as [$label, $url]) {
                $event = str_contains($url, 'meet.ebada.de') ? ' data-hopn-event="Book Call"' : '';
                $out .= '<a class="hopn-doc-action" href="' . e($url) . '" target="_blank" rel="noopener noreferrer"' . $event . '><span>' . $label . '</span>' . $arrow . '</a>';
            }

            return $out . '</div>';
        }, $html);
    }

    /** Allow-list sanitiser for HTML bodies: no scripts, no inline handlers, no javascript: links. */
    public static function sanitizeHtml(string $html): string
    {
        $allowed = '<p><br><strong><b><em><i><u><a><ul><ol><li><h2><h3><h4><blockquote><table><thead><tbody><tr><th><td><code><pre><hr><span>';
        $html = strip_tags($html, $allowed);
        $html = preg_replace('/\s+on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
        $html = preg_replace('/\s+style\s*=\s*("[^"]*"|\'[^\']*\')/i', '', $html);
        $html = preg_replace('/href\s*=\s*("|\')\s*javascript:[^"\']*("|\')/i', 'href="#"', $html);

        return (string) $html;
    }
}
