
@extends('layouts.app')

@section('title', 'Edit Miner')

@section('content')

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit Miner</h2>

        <a href="{{ route('miners.index') }}" class="btn btn-secondary">
            Back to Miners
        </a>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <form method="POST" action="{{ route('miners.update', $miner) }}">
                @csrf
                @method('PUT')

                @include('miners._form')

                <button type="submit" class="btn btn-primary">
                    Update Miner
                </button>

                <a href="{{ route('miners.index') }}" class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>

@endsection
