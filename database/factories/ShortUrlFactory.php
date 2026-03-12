<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\ShortUrl;

class ShortUrlFactory extends Factory
{
    protected $model = ShortUrl::class;

    public function definition(): array
    {
        return [
            'code' => bin2hex(random_bytes(6)),
            'original_url' => $this->faker->url(),
            'created_by' => null,
            'company_id' => null,
            'is_public' => false,
            'visits' => 0,
        ];
    }
}
