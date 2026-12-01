<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use App\Models\Post;
use App\Models\Category;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Inertia\Testing\AssertableInertia as Assert;
use function Pest\Laravel\seed;

uses(RefreshDatabase::class);


beforeEach(function () {

    seed([RoleSeeder::class]);
    $users = User::factory()->count(3)->user()->create();
    Category::factory()->create([
        "name" => "all",
        "user_id" => 1,
        "slug" => "all",
    ]);
    Post::factory()->count(3)->withUser()->recycle($users)->create();
});


it('displays a list of posts', function () {

    $data = $this->get('/posts')
        ->assertOk()
        ->assertInertia(
            fn(Assert $page)  => $page
                ->component('posts/index')
                ->has('posts', 13)
                ->where('posts.current_page', 1)
                ->where('posts.total', 3)
                ->where('posts.per_page', 10)
        );
});

it('should successfully delete a post', function () {

    $user = Post::find(1)->user;

    $this->actingAs($user)->delete('/posts/1')
        ->assertOk()
        ->assertJsonFragment(['message' => "post has been deleted?: 1"])
    ;
});

it('should redirect you to login if you are not logged in and your trying to delete a post', function () {

    $this->delete('/posts/1')
        ->assertRedirectToRoute('login')

    ;
});

it('should forbid you to delete a post if you are not the owner or an admin', function () {

    $user = Post::find(1)->user;
    $notUser = User::find($user->id == 3 ? 2 : $user->id + 1);

    $this->actingAs($notUser)->delete('/posts/1')
        ->assertForbidden()
    ;
});

it('should throttle your request if you make too many requests to create, update, or delete posts', function () {

    $user = Post::find(1)->user;
    $maxAttempts = 3;
    $data = [
        [
            'title' => 'first post',
            'body' => 'first body',
            'name' => 'first',
        ],
        [
            'title' => 'second post',
            'body' => 'second body',
            'name' => 'second',
        ],
        [
            'title' => 'third post',
            'body' => 'third body',
            'name' => 'third',
        ],
        [
            'title' => 'fourth post',
            'body' => 'fourth body',
            'name' => 'fourth',
        ],
    ];

    $this->travel(61)->seconds();

    for ($i = 0; $i < $maxAttempts; $i++) {
        $post = $data[$i];
        $postSlug =  str($post['title'])->lower()->slug('-');
        $catSlug =  str($post['name'])->lower()->slug('-');

        $this->actingAs($user)->post('/posts', $post)
            ->assertRedirectToRoute('posts.show', ['category' => $catSlug, 'post' => $postSlug]);
    }

    $this->actingAs($user)->post('/posts', $data[3])->assertSessionHasErrors([
        'throttle' => 'Too many attempts. Please try again in 60 seconds.'
    ])->assertStatus(302);


    $posts = $user->posts;

    $this->travel(61)->seconds();

    for ($i = 0; $i < $maxAttempts; $i++) {
        $post = [
            'title' => "updated title $i",
            'body' => $posts[$i]->body,
            'name' => $posts[$i]->category->name,
        ];
        $postSlug =  str($post['title'])->lower()->slug('-');
        $catSlug =  str($post['name'])->lower()->slug('-');

        $this->actingAs($user)->put("/posts/" . $posts[$i]->id, $post)

            ->assertRedirectToRoute('posts.show', ['category' => $catSlug, 'post' => $postSlug]);
    };

    $post = [
        'title' => "updated title $i",
        'body' => $posts[0]->body,
        'name' => $posts[0]->name,
    ];


    $this->actingAs($user)->put("/posts/" . $posts[0]->id, $post)
        ->assertSessionHasErrors([
            'throttle' => 'Too many attempts. Please try again in 60 seconds.'
        ])->assertStatus(302);


    $this->travel(61)->seconds();

    for ($i = 0; $i < $maxAttempts; $i++) {

        $this->actingAs($user)->delete("/posts/" . $posts[$i]->id)
            ->assertOk()
            ->assertJsonFragment(['message' => "post has been deleted?: 1"])
        ;
    };

        $this->actingAs($user)->delete("/posts/" . $posts[3]->id)
        ->assertSessionHasErrors([
            'throttle' => 'Too many attempts. Please try again in 60 seconds.'
        ])->assertStatus(302);

});
