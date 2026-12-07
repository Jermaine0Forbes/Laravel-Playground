<?php

namespace App\Http\Controllers;

use App\Models\About;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $about = About::latest()->first();

        $data = [
            "summary" => $about->summary,
            "header" => $about->title,
            "highlight" => $about->highlight,
            "experience" => $about->experience,
            "image" => $about->image,
            "updated" => $about->updated_at,
            "keywords" => "fullstack, PHP developer, Laravel, React developer",
            "title" => "About",
            "description" => "I am a fullstack developer that currently specializes in PHP, React, Javascript, and ASP.net",
            "page" => "about",
        ];

        return view("about-page", $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(About $about)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(About $about)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, About $about)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(About $about)
    {
        //
    }
}
