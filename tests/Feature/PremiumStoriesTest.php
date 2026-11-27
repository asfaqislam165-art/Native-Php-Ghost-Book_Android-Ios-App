<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Story;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PremiumStoriesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_marked_premium_story_appears_on_homepage_and_premium_page(): void
    {
        $category = Category::create([
            'name' => 'Special Ghost Stories',
            'slug' => 'special-ghost-stories',
        ]);
        $story = Story::create([
            'category_id' => $category->id,
            'serial_number' => 1,
            'title' => 'The Midnight Visitor',
            'slug' => 'the-midnight-visitor',
            'content' => 'A chilling encounter.',
            'is_published' => true,
            'is_premium' => false,
        ]);
        $admin = User::factory()->create(['role' => 'admin']);

        $updateResponse = $this->actingAs($admin)->put(route('admin.stories.update', $story), [
            'category_id' => $category->id,
            'serial_number' => 1,
            'title' => $story->title,
            'content' => $story->content,
            'is_published' => '1',
            'is_premium' => '1',
            'price_usd' => '',
        ]);

        $updateResponse->assertRedirect(route('admin.stories.index'));
        $this->assertDatabaseHas('stories', [
            'id' => $story->id,
            'is_premium' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Premium Stories')
            ->assertSee(route('stories.premium'))
            ->assertDontSee('The Midnight Visitor');

        $this->get(route('stories.premium'))
            ->assertOk()
            ->assertSee('The Midnight Visitor');
    }

    public function test_premium_page_only_lists_published_premium_stories(): void
    {
        $category = Category::create([
            'name' => 'Simple Ghost Stories',
            'slug' => 'simple-ghost-stories',
        ]);

        Story::create([
            'category_id' => $category->id,
            'serial_number' => 1,
            'title' => 'Published Premium Story',
            'slug' => 'published-premium-story',
            'content' => 'Premium content.',
            'is_published' => true,
            'is_premium' => true,
        ]);
        Story::create([
            'category_id' => $category->id,
            'serial_number' => 2,
            'title' => 'Published Free Story',
            'slug' => 'published-free-story',
            'content' => 'Free content.',
            'is_published' => true,
            'is_premium' => false,
        ]);
        Story::create([
            'category_id' => $category->id,
            'serial_number' => 3,
            'title' => 'Unpublished Premium Story',
            'slug' => 'unpublished-premium-story',
            'content' => 'Draft content.',
            'is_published' => false,
            'is_premium' => true,
        ]);

        $this->get(route('stories.premium'))
            ->assertOk()
            ->assertSee('Published Premium Story')
            ->assertDontSee('Published Free Story')
            ->assertDontSee('Unpublished Premium Story');
    }

    public function test_premium_collection_lists_stories_beyond_the_first_three(): void
    {
        $category = Category::create([
            'name' => 'Simple Ghost Stories',
            'slug' => 'simple-ghost-stories',
        ]);

        foreach ([1, 2, 3, 4] as $serialNumber) {
            Story::create([
                'category_id' => $category->id,
                'serial_number' => $serialNumber,
                'title' => "Premium Home Story {$serialNumber}",
                'slug' => "premium-home-story-{$serialNumber}",
                'content' => 'A chilling encounter.',
                'is_published' => true,
                'is_premium' => true,
            ]);
        }

        $this->get(route('stories.premium'))
            ->assertOk()
            ->assertSee('Premium Home Story 1')
            ->assertSee('Premium Home Story 2')
            ->assertSee('Premium Home Story 3')
            ->assertSee('Premium Home Story 4');
    }

    public function test_admin_story_list_identifies_premium_access_and_uses_admin_navigation(): void
    {
        $category = Category::create([
            'name' => 'Special Ghost Stories',
            'slug' => 'special-ghost-stories',
        ]);
        Story::create([
            'category_id' => $category->id,
            'serial_number' => 1,
            'title' => 'Members Only',
            'slug' => 'members-only',
            'content' => 'Premium content.',
            'is_published' => true,
            'is_premium' => true,
        ]);
        Story::create([
            'category_id' => $category->id,
            'serial_number' => 2,
            'title' => 'Open Story',
            'slug' => 'open-story',
            'content' => 'Free content.',
            'is_published' => true,
            'is_premium' => false,
        ]);

        $response = $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('admin.stories.index'));

        $response->assertOk()
            ->assertSee('PREMIUM')
            ->assertSee('FREE')
            ->assertSee(route('admin.dashboard'))
            ->assertSee(route('admin.ads.index'))
            ->assertDontSee(route('favourites.index'))
            ->assertDontSee(route('settings.index'));
    }
}
