@extends('layouts.app')

@section('title', 'Organization Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>{{ $tenant->name }} Dashboard</h3>

    <form method="POST" action="{{ route('org.logout') }}">
        @csrf
        <button class="btn btn-danger btn-sm">Logout</button>
    </form>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card border-primary">
            <div class="card-body">
                <h5>Total Staff</h5>
                <p class="display-6">0</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-success">
            <div class="card-body">
                <h5>Total Clients</h5>
                <p class="display-6">0</p>
            </div>
        </div>
    </div>
</div>
@endsection
