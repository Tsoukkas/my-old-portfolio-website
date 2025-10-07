<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CVController extends Controller {
    // Define the 'index' method
    public function index() {
        return view('cv'); // Return the view named 'cv'
    }
}
