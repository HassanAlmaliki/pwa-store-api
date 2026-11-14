<?php

namespace App\Http\Resources;

use App\Models\Pwa;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Pwa
 */
class PwaResource extends JsonResource
{
    /**
     * Transform the resource into an array for public details.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'short_description' => $this->short_description,
            'description' => $this->description,
            'manifest_url' => $this->manifest_url,
            'start_url' => $this->start_url,
            'icon_url' => $this->icon_url,
            'screenshots' => $this->screenshots ?? [],
            'version' => $this->version,
            'rating_average' => (float) $this->rating_average,
            'review_count' => (int) $this->review_count,
            'install_count' => (int) $this->install_count,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
            'category' => $this->whenLoaded('category', fn () => [
                'name' => $this->category->name,
                'name_ar' => $this->category->name_ar,
                'slug' => $this->category->slug,
            ]),
            'developer' => $this->whenLoaded('developer', fn () => [
                'first_name' => $this->developer->first_name,
                'last_name' => $this->developer->last_name,
                'username' => $this->developer->username,
                'avatar_url' => $this->developer->avatar_url,
            ]),
        ];
    }
}
