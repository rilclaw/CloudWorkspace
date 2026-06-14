<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota;

class GroupProfileController extends Controller
{
    /**
     * Display the group profile page.
     */
    public function index()
    {
        $members = Anggota::orderBy('nim', 'asc')->get();
        return view('profile', compact('members'));
    }
}
