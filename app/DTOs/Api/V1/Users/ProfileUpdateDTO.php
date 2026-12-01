<?php

namespace App\DTOs\Api\V1\Users;

final readonly class ProfileUpdateDTO
{
    public function __construct(
        public ?string $firstName,
        public ?string $lastName,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            firstName: isset($data['first_name']) ? (string)$data['first_name'] : null,
            lastName: isset($data['last_name']) ? (string)$data['last_name'] : null,
        );
    }
}
