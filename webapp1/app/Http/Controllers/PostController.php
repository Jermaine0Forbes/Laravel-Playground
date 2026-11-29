<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use Exception;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller implements HasMiddleware
{


    // public static function middleware(): array
    // {
    //     return [
    //         new Middleware('throttle:forms', only: ['store', 'update', 'destroy']),
    //     ];
    // }

    public function __construct()
    {
        $this->middleware('throttle:forms')->only(['store', 'update', 'destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render(
            "posts/index",
            [
                "posts" =>
                Inertia::scroll(
                    fn() =>
                    Post::with(["user:id,name", "category:id,name,slug"])
                        ->select(['id', 'title', 'slug', 'user_id', 'category_id'])
                        ->latest()
                        ->paginate(10)
                )
            ]
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render("posts/create", [
            'categories' =>
            Category::select('name')
                ->pluck('name'),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
        $valid = $request->validated();
        DB::beginTransaction();
        try {

            if ($valid) {
                $name = str($request->input('name'))->trim();
                $cat = Category::where('name', $name)->first();
                if ($cat == null) {
                    $cat = Category::firstOrCreate(['name' => $name, 'user_id' => $request->user()->id]);
                }
                $post = Post::create(array_merge($valid, ["category_id" => $cat->id, 'user_id' => $request->user()->id]));
                DB::commit();
            }
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }



        return redirect("/posts/$cat->slug/$post->slug");
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category, Post $post)
    {
        return Inertia::render('posts/show', [
            'category' => $category,
            'post' => $post
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return Inertia::render('posts/edit', [
            'post' => $post,
            'category' => $post->category,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostRequest $request, Post $post)
    {
        DB::beginTransaction();
        try {
            $post->title = $request->input('title');
            $post->body = $request->input('body');
            $post->save();
            $cSlug = $post->category->slug;
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
        return redirect()->route('posts.show', ['category' => $cSlug, 'post' => $post->slug]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        Gate::authorize('can peform action on post', $post);
        $result =  $post->delete();
        return response()->json(['message' => "post has been deleted?: " . $result], 200);
    }
}
