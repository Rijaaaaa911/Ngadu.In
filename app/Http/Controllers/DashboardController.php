<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $pengaduans = Pengaduan::where('user_id', auth()->id())->get();
        return view('dashboard', compact('pengaduans'));
    }
}
