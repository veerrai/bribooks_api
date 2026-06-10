<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;


Route::get('/', function () {
    return view('welcome');
});


Route::match(['get', 'post'], '/test-upload', function (Request $request) {

    dd(
        $_FILES,
        $request->all(),
        $request->hasFile('document'),
        $request->file('document')
    );

});
