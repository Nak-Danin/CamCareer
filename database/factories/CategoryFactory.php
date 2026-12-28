<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        $categories = [
            'Healthcare' => 'fi fi-rr-heart',
            'Finance' => 'fi fi-rr-coins',
            'Technology' => 'fi fi-rr-computer',
            'Marketing' => 'fi fi-rr-bullhorn',
            'Education' => 'fi fi-rr-graduation-cap',
            'Hospitality' => 'fi fi-rr-bell-concierge',
            'Logistics' => 'fi fi-rr-truck',
            'Real Estate' => 'fi fi-rr-building',
            'Customer Service' => 'fi fi-rr-headset',
            'Human Resources' => 'fi fi-rr-users',
            'Design' => 'fi fi-rr-palette',
            'Business Development' => 'fi fi-rr-chart-line-up',
        ];

        $categoryName = fake()->unique()->randomElement(array_keys($categories));

        return [
            'category_name' => $categoryName,
            'icon' => $categories[$categoryName],
        ];
    }
}
