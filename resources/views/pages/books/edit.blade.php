@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Edit Buku</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('books.index') }}">Katalog Buku</a></li>
            <li class="breadcrumb-item active">{{ Str::limit($book->judul, 40) }}</li>
        </ol>
    </nav>
</div>

<form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('pages.books._form', ['book' => $book])
</form>
@endsection
