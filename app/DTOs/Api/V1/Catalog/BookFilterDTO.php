<?php

namespace App\DTOs\Api\V1\Catalog;

use App\Enums\BookSort;

final readonly class BookFilterDTO
{
    public function __construct(
        public ?int $authorId = null,
        public ?int $genreId = null,
        public ?int $yearFrom = null,
        public ?int $yearTo = null,
        public ?float $priceFrom = null,
        public ?float $priceTo = null,
        public BookSort $sort = BookSort::Newest,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data, ?BookSort $sort = null): self
    {
        return new self(
            authorId: isset($data['author_id']) ? (int) $data['author_id'] : null,
            genreId: isset($data['genre_id']) ? (int) $data['genre_id'] : null,
            yearFrom: isset($data['year_from']) ? (int) $data['year_from'] : null,
            yearTo: isset($data['year_to']) ? (int) $data['year_to'] : null,
            priceFrom: isset($data['price_from']) ? (float) $data['price_from'] : null,
            priceTo: isset($data['price_to']) ? (float) $data['price_to'] : null,
            sort: $sort ?? (isset($data['sort']) ? BookSort::from((string) $data['sort']) : BookSort::Newest),
        );
    }
}
