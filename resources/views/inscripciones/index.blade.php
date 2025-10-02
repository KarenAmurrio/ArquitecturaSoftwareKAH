@extends('layouts.app') 
@section('title','Listado de Inscripciones') 
@section('content') 
<h1 class="text-2xl font-bold mb-4">Inscripciones</h1> 
<a href="{{ route('inscripciones.create') }}" class="bg-blue-500 text-white px-4 py-2  rounded">Nueva Inscripcion</a> 
<table class="table-auto w-full mt-4 border"> 
 <thead> 
 <tr class="bg-gray-200"> 
 <th class="px-4 py-2">Curso_ID</th> 
 <th class="px-4 py-2">Persona_ID</th> 
 <th class="px-4 py-2">Fecha</th> 
 </tr> 
 </thead> 
 <tbody> 
 @foreach($inscripciones as $inscripcion) 
 <tr> 
 <td class="border px-4 py-2">{{ $inscripcion->curso_id }}</td> 
 <td class="border px-4 py-2">{{ $inscripcion->persona_id }}</td>  <td class="border px-4 py-2">{{ $inscripcion->fecha }}</td> 
 </tr> 
 @endforeach 
 </tbody> 
</table> 
@endsection 