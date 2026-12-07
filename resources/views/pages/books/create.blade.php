@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Tambah Buku Baru</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('books.index') }}">Katalog Buku</a></li>
            <li class="breadcrumb-item active">Tambah Buku</li>
        </ol>
    </nav>
</div>

<form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('pages.books._form')
</form>
@endsection
