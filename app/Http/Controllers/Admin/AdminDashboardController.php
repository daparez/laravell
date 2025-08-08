<?php

namespace App\Http\Controllers\Admin;

use App\Models\Skill;
use App\Models\peminjaman;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Informasi;
class AdminDashboardController extends Controller
{
public function index()
    {
        $informasi = Informasi::count();
        $skills = Skill::count();
        
       
        return view('pages.admin.dashboard', compact('informasi', 'skills', ));
    }
}
