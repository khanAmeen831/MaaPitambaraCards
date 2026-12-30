<?php

namespace App\Services;

use App\Repositories\LegalPagesRepository;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use InvalidArgumentException;

class LegalPagesService
{
    private const POLICY_COLUMNS = [
        'refund' => 'refund_content',
        'shipping' => 'shipping_content',
    ];

    public function edit(): array
    {
        $this->authorize();

        return app(LegalPagesRepository::class)->get();
    }

    public function editPolicy(string $policy): string
    {
        $this->authorize();

        return app(LegalPagesRepository::class)->get()[$this->policyColumn($policy)];
    }

    public function save(array $input): void
    {
        $this->authorize();
        $data = Validator::make($input, [
            'termsContent' => ['required', 'string', 'max:50000'],
            'privacyContent' => ['required', 'string', 'max:50000'],
        ])->validate();

        app(LegalPagesRepository::class)->update([
            'terms_content' => app(LegalContentSanitizer::class)->sanitize($data['termsContent']),
            'privacy_content' => app(LegalContentSanitizer::class)->sanitize($data['privacyContent']),
        ]);
    }

    public function savePolicy(string $policy, string $content): void
    {
        $this->authorize();
        $column = $this->policyColumn($policy);
        $data = Validator::make(['content' => $content], [
            'content' => ['required', 'string', 'max:50000'],
        ])->validate();

        app(LegalPagesRepository::class)->update([
            $column => app(LegalContentSanitizer::class)->sanitize($data['content']),
        ]);
    }

    private function policyColumn(string $policy): string
    {
        return self::POLICY_COLUMNS[$policy]
            ?? throw new InvalidArgumentException('Unsupported legal policy.');
    }

    private function authorize(): void
    {
        if (! Auth::guard('admin')->check()) {
            throw new AuthenticationException('Unauthenticated.', ['admin'], route('admin.login'));
        }
    }
}
