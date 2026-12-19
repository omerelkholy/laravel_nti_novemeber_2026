<?php

use App\Http\Controllers\IdeaController;
use App\Models\Idea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\Request as FacadesRequest;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', [
        "ideas" => [
            "learning PHP",
            "trying to have good skills",
            "walking my dog"
        ]
    ]);
    // return view('welcome', [
    //     "name" => request('person') ?? "Guest"
    // ]);
    // return view('welcome', compact(['person']));
});


// Route::view('/', 'welcome');

Route::get('about', function () {
    return view('about');
});

Route::get('contact', function () {
    return view('contact');
});

// Route::get('ideas', [IdeaController::class, 'index']);
// Route::get('ideas/create', [IdeaController::class, 'create']);
// Route::post('ideas', [IdeaController::class, 'store']);
// Route::get('ideas/{idea}', [IdeaController::class, 'show']);
// Route::get('ideas/{idea}/edit', [IdeaController::class, 'edit']);
// Route::patch('ideas/{idea}', [IdeaController::class, 'update']);
// Route::delete('ideas/{idea}', [IdeaController::class, 'destroy']);


Route::resource('ideas', IdeaController::class);






// //* index
// Route::get('ideas', function () {
//     // $ideas = session()->get('ideas', []);
//     // $ideas = DB::table('ideas')->get();
//     $ideas = Idea::all();
//     // dd($ideas);
//     return view('ideas.index', [
//         "ideas" => $ideas
//     ]);
// });

// //* create
// Route::get('ideas/create', function() {
//     return view('ideas.create');
// });

// //* store
// Route::post('ideas', function (Request $request) {
//     // dd(request('idea'));
//     // $idea = FacadesRequest::input('idea');
//     // dd($idea);
//     // $idea = $request->input('idea');
//     // $idea = $request->idea;
//     // dd($idea);
//     // session()->push('ideas', request('idea'));
//     Idea::create([
//         "description" => $request->description
//     ]);
//     return redirect('/ideas');
// });

// //* show
// Route::get('ideas/{idea}', function(Idea $idea){
//     // $idea = Idea::findOrFail($id);
//     return view('ideas.show', [
//         "idea" => $idea
//     ]);
// });

// //* edit
// Route::get('ideas/{idea}/edit', function(Idea $idea) {
//     return view('ideas.edit', [
//         'idea' => $idea
//     ]);
// });

// //* update
// Route::patch('ideas/{idea}', function(Request $request, Idea $idea) {
//     $idea->update([
//         "description" => $request->description
//     ]);

//     return redirect("ideas/$idea->id");
// });


// //* destroy
// Route::delete('ideas/{idea}', function(Idea $idea) {
//     $idea->delete();
//     return redirect('/ideas');
// });

// // Route::get('delete-ideas', function() {
// //     session()->forget('ideas');

// //     return redirect('/ideas');
// // });