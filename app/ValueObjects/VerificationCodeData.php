<?php

namespace App\ValueObjects;

final readonly class VerificationCodeData
{
    public function __construct(
        public string $code,
        public int $attempts = 0,
    ) {
    }

    public function incrementAttempts(): self
    {
        return new self(
            code: $this->code,
            attempts: $this->attempts + 1,
        );
    }

    /**
     * @return array{code: string, attempts: int}
     */
    public function toArray(): array
    {
        return [
            'code' => $this->code,
            'attempts' => $this->attempts,
        ];
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            code: (string) ($data['code'] ?? ''),
            attempts: (int) ($data['attempts'] ?? 0),
        );
    }
}
