<?php

namespace App\Http\Resources\Reviews;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Review
 */
final class ReviewResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $helpfulness = $this->resource->getAttribute('helpfulness');
        $user = $this->whenLoaded('user');

        $authorData = null;

        if (!$this->is_anonymous && $user !== null) {
            $fullName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
            $authorData = [
                'id' => $user->id,
                'name' => $fullName !== '' ? $fullName : __('messages.reviews.anonymous_user', ['id' => $user->id]),
            ];
        }

        return [
            'id' => $this->id,
            'rating' => $this->rating,
            'text' => $this->text,
            'pros' => $this->pros,
            'cons' => $this->cons,
            'is_anonymous' => $this->is_anonymous,
            'helpfulness' => is_numeric($helpfulness) ? (int)$helpfulness : 0,
            'author' => $authorData,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
