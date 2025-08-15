@extends('admin.adminlayout.admin')
@section('title', 'Gérer le contenu des pages')

@section('content')
    <h1>Gérer le contenu des pages</h1>
    <p>Sélectionnez une page à modifier.</p>

    <div class="list-group">
      @foreach ($pages as $page)
        <a href="{{ route('admin.content.edit', $page->slug) }}" class="list-group-item list-group-item-action">
            {{ $page->title }}
        </a>
      @endforeach
    </div>
@endsection
