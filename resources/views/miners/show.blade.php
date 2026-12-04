
@extends('layouts.app')

@section('title', 'Miner Details')

@section('content')

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Miner Details</h2>

        <div>
            <a href="{{ route('miners.edit', $miner) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>

            <a href="{{ route('miners.index') }}" class="btn btn-secondary">
                Back
            </a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th width="25%">Miner Name</th>
                    <td>{{ $miner->name }}</td>
                </tr>

                <tr>
                    <th>IP Address</th>
                    <td>{{ $miner->ip_address }}</td>
                </tr>

                <tr>
                    <th>Pool URL</th>
                    <td>{{ $miner->pool_url }}</td>
                </tr>

                <tr>
                    <th>Worker Name</th>
                    <td>{{ $miner->worker_name }}</td>
                </tr>

                <tr>
                    <th>Created By</th>
                    <td>{{ $miner->creator?->name ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td>
                        @if($miner->status)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Created At</th>
                    <td>{{ $miner->created_at->format('d M Y h:i A') }}</td>
                </tr>

                <tr>
                    <th>Updated At</th>
                    <td>{{ $miner->updated_at->format('d M Y h:i A') }}</td>
                </tr>

            </table>

        </div>
    </div>

</div>

@endsection
