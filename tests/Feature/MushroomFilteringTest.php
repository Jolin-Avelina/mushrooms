<?php

namespace Tests\Feature;

use App\Models\Mushroom;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MushroomFilteringTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_filters_combine_across_fields_and_accept_no_bruises(): void
    {
        $match = $this->createMushroom([
            'name' => 'Autumn Amanita',
            'genus_name' => 'Amanita',
            'edibility' => 'p',
            'has_bruises' => false,
            'season' => ['a', 'w'],
            'habitat' => ['d'],
            'spore_print' => ['w'],
        ]);

        $this->createMushroom([
            'name' => 'Summer Amanita',
            'genus_name' => 'Amanita',
            'edibility' => 'p',
            'has_bruises' => true,
            'season' => ['s'],
            'habitat' => ['g'],
            'spore_print' => ['n'],
        ]);

        $this->get(route('mushrooms.search', [
            'searchEdible' => 'p',
            'searchBruise' => '0',
            'searchSeason' => 'a',
            'searchHabitat' => 'd',
            'searchSporePrintColor' => 'w',
        ]))
            ->assertOk()
            ->assertViewHas('mushrooms', function ($mushrooms) use ($match) {
                return $mushrooms->modelKeys() === [$match->id];
            });
    }

    public function test_name_or_genus_filter_is_combined_with_edibility(): void
    {
        $match = $this->createMushroom([
            'name' => 'Death Cap',
            'genus_name' => 'Amanita',
            'edibility' => 'e',
        ]);

        $this->createMushroom([
            'name' => 'Fly Agaric',
            'genus_name' => 'Amanita',
            'edibility' => 'p',
        ]);

        $this->get(route('mushrooms.search', [
            'searchName' => 'Amanita',
            'searchEdible' => 'e',
        ]))
            ->assertOk()
            ->assertViewHas('mushrooms', function ($mushrooms) use ($match) {
                return $mushrooms->modelKeys() === [$match->id];
            });
    }

    private function createMushroom(array $attributes = []): Mushroom
    {
        return Mushroom::create(array_merge([
            'name' => 'Test Mushroom',
            'image_link' => 'https://example.test/mushroom.jpg',
            'wikipedia_link' => 'https://example.test/mushroom',
            'genus_name' => 'Test',
            'specific_name' => 'mushroom',
            'book_name' => 'Test Mushroom',
            'edibility' => 'e',
            'edibility_notes' => 'Test notes',
            'poisonous' => 'n',
            'has_bruises' => false,
            'spore_print' => ['w'],
            'habitat' => ['d'],
            'season' => ['a'],
            'enrichable' => false,
        ], $attributes));
    }
}
