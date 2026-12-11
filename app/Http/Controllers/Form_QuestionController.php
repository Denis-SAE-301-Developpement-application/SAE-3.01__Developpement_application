<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Form_QuestionController extends Controller
{
    public function form_question(){ 
        return view('form_question');    
    }
}
