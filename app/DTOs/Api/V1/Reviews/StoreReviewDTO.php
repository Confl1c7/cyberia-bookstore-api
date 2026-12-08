<?php

namespace App\DTOs\Api\V1\Reviews;

final readonly class StoreReviewDTO
{
    public function __construct(
        public int $rating,
        public string $text,
        public ?string $pros = null,
        public ?string $cons = null,
        public bool $isAnonymous = false,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            rating: (int)$data['rating'],
            text: (string)$data['text'],
            pros: isset($data['pros']) && $data['pros'] !== '' ? (string)$data['pros'] : null,
            cons: isset($data['cons']) && $data['cons'] !== '' ? (string)$data['cons'] : null,
            isAnonymous: (bool)($data['is_anonymous'] ?? false),
        );
    }
}
