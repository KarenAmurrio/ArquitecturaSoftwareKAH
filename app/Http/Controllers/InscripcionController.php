<?php

namespace App\Http\Controllers;

use App\Models\Inscripcion;
use Illuminate\Http\Request;

class InscripcionController extends Controller
{ 
 public function index() 
 { 
 $inscripciones = Inscripcion::all(); 
 return view('inscripciones.index', compact('inscripciones'));  } 

 public function create() 
 { 
 return view('inscripciones.create'); 
 }

 public function store(Request $request)
 {  
 Inscripcion::create($request->all()); 

 return redirect()->route('inscripciones.index'); 
 } 
} 