<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index () {
        $nama = "Adji Pratama";
        $email = "adjipratama010@gmail.com";
        $bio= "Saya adalah mahasiswa teknik informatika semester 5 di universitas sains al-qur'an"; 
        return view('profile',compact('nama','email','bio'));

    }
}
