@extends('layouts.app') 
@section('title','Listado de Personas') 
@section('content') 
<h1 class="text-2xl font-bold mb-4">Personas</h1> 
<a href="{{ route('personas.create') }}" class="bg-blue-500 text-white px-4 py-2  rounded">Nueva Persona</a> 
<table class="table-auto w-full mt-4 border"> 
 <thead> 
 <tr class="bg-gray-200"> 
 <th class="px-4 py-2">Nombres</th> 
 <th class="px-4 py-2">Apellidos</th> 
 <th class="px-4 py-2">Sexo</th> 
 </tr> 
 </thead> 
 <tbody> 
 @foreach($personas as $persona) 
 <tr> 
 <td class="border px-4 py-2">{{ $persona->nombres }}</td> 
 <td class="border px-4 py-2">{{ $persona->apellidos }}</td>  <td class="border px-4 py-2">{{ $persona->sexo }}</td> 
 </tr> 
 @endforeach 
 </tbody> 
</table> 
@endsection 