<?php

namespace App\Services;

use App\Repositories\LegalPagesRepository;
use DOMDocument;
use DOMElement;
use DOMNode;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class LegalPagesService
{
    private const ALLOWED_ELEMENTS = [
        'a', 'blockquote', 'br', 'em', 'h2', 'h3', 'h4', 'hr', 'li', 'ol', 'p', 'strong', 'u', 'ul',
    ];

    private const ELEMENTS_TO_REMOVE = ['iframe', 'object', 'script', 'style', 'svg', 'template'];

    public function edit(): array
    {
        $this->authorize();

        return app(LegalPagesRepository::class)->get();
    }

    public function save(array $input): void
    {
        $this->authorize();
        $data = Validator::make($input, [
            'termsContent' => ['required', 'string', 'max:50000'],
            'privacyContent' => ['required', 'string', 'max:50000'],
        ])->validate();

        app(LegalPagesRepository::class)->update([
            'terms_content' => $this->sanitizeHtml($data['termsContent']),
            'privacy_content' => $this->sanitizeHtml($data['privacyContent']),
        ]);
    }

    private function sanitizeHtml(string $html): string
    {
        $document = new DOMDocument('1.0', 'UTF-8');
        $previousErrorSetting = libxml_use_internal_errors(true);

        try {
            $document->loadHTML(
                '<?xml encoding="UTF-8"><html><body><div>'.$html.'</div></body></html>',
                LIBXML_HTML_NODEFDTD | LIBXML_HTML_NOIMPLIED | LIBXML_NONET,
            );
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousErrorSetting);
        }

        $container = $document->getElementsByTagName('div')->item(0);
        if ($container === null) {
            return '';
        }

        foreach (iterator_to_array($container->childNodes) as $child) {
            $this->sanitizeNode($child);
        }

        $sanitized = '';
        foreach ($container->childNodes as $child) {
            $sanitized .= $document->saveHTML($child);
        }

        return $sanitized;
    }

    private function sanitizeNode(DOMNode $node): void
    {
        if (! $node instanceof DOMElement) {
            return;
        }

        $tag = strtolower($node->tagName);
        $parent = $node->parentNode;

        if (in_array($tag, self::ELEMENTS_TO_REMOVE, true)) {
            $parent?->removeChild($node);

            return;
        }

        if (! in_array($tag, self::ALLOWED_ELEMENTS, true)) {
            foreach (iterator_to_array($node->childNodes) as $child) {
                $this->sanitizeNode($child);
            }

            if ($parent !== null) {
                while ($node->firstChild !== null) {
                    $parent->insertBefore($node->firstChild, $node);
                }

                $parent->removeChild($node);
            }

            return;
        }

        $href = $tag === 'a' ? trim($node->getAttribute('href')) : '';
        while ($node->attributes->length > 0) {
            $node->removeAttributeNode($node->attributes->item(0));
        }
        if ($tag === 'a' && $this->isSafeLink($href)) {
            $node->setAttribute('href', $href);
        }

        foreach (iterator_to_array($node->childNodes) as $child) {
            $this->sanitizeNode($child);
        }
    }

    private function isSafeLink(string $href): bool
    {
        if ($href === '') {
            return false;
        }

        $normalizedHref = preg_replace('/[\x00-\x20\x7f]+/u', '', $href) ?? $href;
        $scheme = parse_url($normalizedHref, PHP_URL_SCHEME);

        return $scheme === null
            ? str_starts_with($href, '/') || str_starts_with($href, '#')
            : in_array(strtolower($scheme), ['http', 'https', 'mailto'], true);
    }

    private function authorize(): void
    {
        if (! Auth::guard('admin')->check()) {
            throw new AuthenticationException('Unauthenticated.', ['admin'], route('admin.login'));
        }
    }
}
