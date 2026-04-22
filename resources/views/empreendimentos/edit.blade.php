@extends('layouts.app')

@section('title', 'Editar Empreendimento')
@section('page_title', 'Editar Empreendimento')

@section('content')
    <form action="{{ route('empreendimentos.update', $empreendimento->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('empreendimentos._form', ['botao' => 'Atualizar'])
    </form>
@endsection