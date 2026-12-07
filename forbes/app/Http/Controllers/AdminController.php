<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use App\Models\About;
use App\Models\Skill;
use App\Models\Skillset;
use App\Models\Framework;
use App\Models\Library;
use App\Models\MadeWith;
use App\Models\Image;
use Carbon\Carbon;
use App\Models\Project;
use App\Models\Contact;
use App\Models\Address;

class AdminController extends Controller
{

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth:admin');
    }


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = "Dashboard";

        $address = Address::latest()->limit(15)->get();

        $data_array = [
            "Title" => $title,
            "address" => $address,
        ];

        return view('admin', $data_array);
    }

    public function showRegisterForm()
    {
        return view('auth.admin-register');
    }

    public function register(Request $req)
    {

        $this->validate($req, [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:6|confirmed',
        ]);

        Admin::create([
            'name' => $req->name,
            'email' => $req->email,
            'password' => bcrypt($req->password),
        ]);

        return redirect()->intended(route('admin.dashboard'));
    }

    public function portfolioIndex()
    {

        $project = Project::orderBy('pro_id', 'desc')->get();
        $id = Project::orderBy('pro_id', 'desc')->pluck("pro_id")->first();
        $Title = "Edit Home Page";
        $num = $id + 1;

        $data_array = [
            "Title" => $Title,
            "project" => $project,
            "new" => $num
        ];
        return view("admin-portfolio", $data_array);
    }

    public function portfolioPage($id)
    {
        $project = Project::find($id);
        if (empty($project)) {
            $Title = "Edit Home Page Number {$id}";

            $data_array = [
                "Title" => $Title,

            ];
            return view("admin-portfolio-new", $data_array);
        } else {

            $Title = "Edit Home Page Number {$id}";

            $data_array = [
                "Title" => $Title,
                "pro" => $project,

            ];
            return view("admin-portfolio-page", $data_array);
        }
    }
    public function portfolioPageStore(Request $r, $id)
    {

        $frame_count = $r->framework_total;
        $lang_count = $r->language_total;
        $lib_count = $r->library_total;
        $med_count = $r->medium_total;
        $small_count = $r->small_total;

        Project::saveProject($id, $r);


        Framework::saveFramework($id, $frame_count, $r);


        MadeWith::saveLanguages($id, $lang_count, $r);


        Library::saveLibraries($id, $lib_count, $r);


        Image::saveImages($id, $med_count, $small_count, $r);



        return redirect("/");
    }

    public function skills()
    {
        // $skill  = Skill::latest()->select('title','summary')->get();
        $skill  = Skill::select('title', 'summary')->latest()->first();
        // $set  = Skillset::select("name","rank","position","year","current")->where("hide",0)->get();
        $set  = Skillset::select("name", "rank", "position", "year", "current")->get();
        $nothing = "nothing";
        $title = "Edit Skills Page";

        if (empty($skill)) {
            $skill = (object)[];
            $skill->title = $nothing;
            $skill->summary = $nothing;
        }

        $data_array = [
            "Title" => $title,
            "title" => $skill->title,
            "summary" => $skill->summary,
            "set" => $set
        ];

        return view('admin-skills', $data_array);
    }


    public function skillsStore(Request $r)
    {

        $counter = $r->row + 1;
        $c = 1;
        $x = "name-{$c}";

        //dd($r->input($x));

        if (Skill::where('summary', $r->summary)->exists()) {

            $updated_data = [
                "title" => $r->title,
                "summary" => $r->summary
            ];

            Skill::where('summary', $r->summary)->update($updated_data);
        } else {

            $skill = new Skill;
            $skill->title = $r->title;
            $skill->summary = $r->summary;
            $skill->save();
        }




        for ($c; $c < $counter; $c++) {
            if (Skillset::where('name', $r->input("name-{$c}"))->exists()) {

                $updated_data = [
                    "name" => $r->input("name-{$c}"),
                    "rank" => $r->input("rank-{$c}"),
                    "position" => $r->input("position-{$c}"),
                    "year" => $r->input("year-{$c}"),
                    "current" => $r->input("current-{$c}")

                ];

                Skillset::where('name', $r->input("name-{$c}"))->update($updated_data);
            } else {


                $set = new Skillset;
                $set->name = $r->input("name-{$c}");
                $set->rank = $r->input("rank-{$c}");
                $set->position = $r->input("position-{$c}");
                // $set->year = $r->input("year-{$c}");
                $set->year = new Carbon($r->input("year-{$c}"));
                $set->current = $r->input("current-{$c}");
                $set->save();
            }
        }


        return redirect('/skills');
    }

    public function about()
    {
        $data = About::latest()->first();
        $nothing = "";


        if (empty($data)) {
            $data = (object)[];
            $data->title = (empty($data->title)) ? $nothing : $data->title;
            $data->summary = (empty($data->summary)) ? $nothing : $data->summary;
            $data->highlight = (empty($data->highlight)) ? $nothing : $data->highlight;
            $data->experience = (empty($data->experience)) ? $nothing : $data->experience;
            $data->image  = (empty($data->image)) ? $nothing : $data->image;
        }


        $data_array = [
            "summary" => $data->summary,
            "title" => $data->title,
            "highlight" => $data->highlight,
            "experience" => $data->experience,
            "image" => $data->image,
            "Title" => "Edit About Page"
        ];

        return view('admin-about', $data_array);
    }

    public function aboutStore(Request $r)
    {
        $data = new About;
        $data->title = $r->title;
        $data->summary = $r->summary;
        $data->highlight = $r->highlight;
        $data->experience = $r->experience;
        $data->image = $r->image;
        $data->save();

        return redirect('/about');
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
    public function show(Admin $admin)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Admin $admin)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Admin $admin)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Admin $admin)
    {
        //
    }
}
