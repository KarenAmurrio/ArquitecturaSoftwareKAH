<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use Illuminate\Http\Request;

class PersonaController extends Controller
{ 
 public function index() 
 { 
 $personas = Persona::all(); 
 return view('personas.index', compact('personas'));  } 

 public function create() 
 { 
 return view('personas.create'); 
 }

 public function store(Request $request)
 {  
 Persona::create($request->all()); 

 return redirect()->route('personas.index'); 
 } 
} 
