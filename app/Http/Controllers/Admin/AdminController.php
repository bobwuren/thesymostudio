<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.admindashboard');
    }

    // Affiche la page des paramètres
    public function settings()
    {
        return view('admin.adminsetting.index');
    }

    // Affiche la page d'édition de contenu
    public function editContent($id)
    {

        return view('admin.content.edit', ['id' => $id]);
    }
}
