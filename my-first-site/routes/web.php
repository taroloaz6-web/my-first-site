
<?php
use Illuminate\Support\Facades\Route;

Route::get('/', function () { $username = 'John';
    return view('welcome', [ 'name' => $username,
        'day' => "Hétfő",
        'number' => 1,
        'logikai' => false
    ]);
});


Route::get('/pass-array', function () {
    $tasks = ['Elmenni a boltba', 'Elmenni a piacra', 'Elmenni a munkahelyre'];
    /*return view('taskslist', [
    ]);*/
    'tasks' => $tasks
    //with (MI LEGYEN A VÁLTOZÓ NEVE A VIEWBEN, with után nagybetű!!!!!) //return view('taskslist')->withTasks($tasks);
    return view('taskslist')->with([
        'tasks' => $tasks,
    ]);
});
Route::view('/contact', 'contact');

Route::get('/request-test', function () {
    return view('request-inputs')->with([
        'title'=>request('title')
    ]);
});

Route::get('/posts/{post}', function () {
    $posts = [
        "first-post"=>"Ez az első poszt tartalma",
        "second-post"=>"Ez a második poszt tartalma",
        "third-post"=>"Ez a harmadik poszt tartalma"
    ];

    if (array_key_exists($post,$posts)) {
        abort(404);
    }
    return view('post')->with([
        'post'=>$posts[$post] ?? "Nincs ilyen poszt! :("
    ]);
});


