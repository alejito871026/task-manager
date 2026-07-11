@extends('layouts.app')

@section('titulo', 'Posts Externos')
@section('titulo_pagina', 'Consumo API Externa')

@section('contenido')
<div class="card shadow">
    <div class="card-body">
        @if ($error)
            <div class="alert alert-warning" role="alert">
                {{ $error }}
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Titulo</th>
                        <th>Cuerpo</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($posts as $post)
                        <tr>
                            <td>{{ $post['id'] }}</td>
                            <td>{{ $post['title'] }}</td>
                            <td>{{ $post['body'] }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
