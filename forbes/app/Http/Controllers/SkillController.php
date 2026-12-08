<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\Skillset;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $skill = Skill::latest()->select("title", "summary", "updated_at")->first();
        // dd($skill);
        $title = $skill->title;
        $summary = $skill->summary;
        $updated = $skill->updated_at;

        $set = Skillset::where("hide", 0)->get();

        $data = [
            "header" => $title,
            "summary" => $summary,
            "set" => $set,
            "updated" => $updated,
            "keywords" => "React, PHP, Javascript, Laravel, ASP.net, MySQL",
            "title" => "Skills",
            "description" => "As a web developer here are the current skills I'm specializing in: React, Laravel, ASP.net, Node.js",
            "page" => "skills",
        ];

        return view('custom-skills', $data);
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
    public function show(Skill $skill)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Skill $skill)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Skill $skill)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Skill $skill)
    {
        //
    }
}
