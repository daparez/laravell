<?php

namespace App\Http\Controllers;
use App\Models\Informasi;
use App\Models\Skill;
use Illuminate\Http\Request;

class homeController extends Controller
{
    public function index(){
         $informasi = Informasi::first();
         $skills = Skill::all();
        return view('welcome', compact('skills'));
    }
}
