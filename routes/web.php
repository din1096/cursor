<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    // Laad portfolio data als JSON bestaat
    $portfolio = file_exists(storage_path('portfolio.json')) 
        ? json_decode(file_get_contents(storage_path('portfolio.json')), true)
        : [];
    
    return view('home', compact('portfolio'));
})->name('home');


Route::get('/projects', function () {
    // Laad projecten data als JSON bestaat
    $projects = file_exists(storage_path('projects.json')) 
        ? json_decode(file_get_contents(storage_path('projects.json')), true)
        : [];
    
    return view('project', compact('projects'));
})->name('projects');
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    
    // CMS Dashboard
    Route::get('/cms', function () {
        // Laad portfolio data als JSON bestaat
        $portfolio = file_exists(storage_path('portfolio.json')) 
            ? json_decode(file_get_contents(storage_path('portfolio.json')), true)
            : [];

        // Laad projecten data als JSON bestaat
        $projects = file_exists(storage_path('projects.json')) 
            ? json_decode(file_get_contents(storage_path('projects.json')), true)
            : [];

        return view('cms', compact('portfolio', 'projects'));
    })->name('cms');

    // Portfolio opslaan
    Route::post('/cms/portfolio', function(Request $request){
        $data = $request->only(['name','age','email','phone','education','experience','qualities','about']);
        file_put_contents(storage_path('portfolio.json'), json_encode($data, JSON_PRETTY_PRINT));
        return back()->with('success', 'Portfolio succesvol bijgewerkt!');
    })->name('cms.portfolio.save');

    // Project toevoegen
    Route::post('/cms/project', function(Request $request){
        $projects = file_exists(storage_path('projects.json')) 
            ? json_decode(file_get_contents(storage_path('projects.json')), true)
            : [];

        $newProject = $request->only(['name','description']);

        $projects[] = $newProject; // toevoegen aan array

        file_put_contents(storage_path('projects.json'), json_encode($projects, JSON_PRETTY_PRINT));

        return back()->with('success', 'Project succesvol toegevoegd!');
    })->name('cms.project.save');

    // Project verwijderen
    Route::delete('/cms/project', function(Request $request){
        $projects = file_exists(storage_path('projects.json')) 
            ? json_decode(file_get_contents(storage_path('projects.json')), true)
            : [];

        $index = $request->input('index');
        
        if (isset($projects[$index])) {
            unset($projects[$index]);
            $projects = array_values($projects); // Re-index array
            file_put_contents(storage_path('projects.json'), json_encode($projects, JSON_PRETTY_PRINT));
            return back()->with('success', 'Project succesvol verwijderd!');
        }

        return back()->with('error', 'Project niet gevonden!');
    })->name('cms.project.delete');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
