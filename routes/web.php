<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;

Route::get('/', function () {
    // Esto crea la tabla automáticamente si no existe para que no sufras con el SQL
    if (!Schema::hasTable('tasks')) {
        Schema::create('tasks', function ($table) {
            $table->id();
            $table->string('title');
            $table->timestamps();
        });
    }
    $tasks = DB::table('tasks')->get();
    return view('todo', ['tasks' => $tasks]);
});

Route::post('/add', function (Request $request) {
    DB::table('tasks')->insert(['title' => $request->title]);
    return back();
})->name('add');

Route::delete('/delete/{id}', function ($id) {
    DB::table('tasks')->where('id', $id)->delete();
    return back();
})->name('delete');