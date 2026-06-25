<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

class FasilitasController extends Controller
{
    public function index()
    {
        return view('user.fasilitas.index');
    }

    public function ebv()
    {
        return view('user.fasilitas.ebv');
    }

    public function sapimastitis()
    {
        return view('user.fasilitas.sapi-mastitis');
    }

    public function MilkFeverPadaSapi()
    {
        return view('user.fasilitas.Milk-Fever-Pada-Sapi');
    }

    public function evaluasi()
    {
        return view('user.fasilitas.evaluasi');
    }

    public function pengeruh() {
        return view(user.fasilitas.pengaruh);
    }

    public function danpak() {
        return view(user.fasilitas.danpak);
    }
}