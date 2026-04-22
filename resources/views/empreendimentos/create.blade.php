@extends('layouts.app')

@section('title', 'Novo Empreendimento')
@section('page_title', 'Cadastrar Empreendimento')

@section('content')
    <form action="{{ route('empreendimentos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('empreendimentos._form', ['botao' => 'Salvar'])
    </form>
@endsection