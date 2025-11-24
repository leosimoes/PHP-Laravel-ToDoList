<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Routing\Controller;

class StaticPagesController  extends Controller
{
    public function home() {
        return view('statics.home');
    }

}
