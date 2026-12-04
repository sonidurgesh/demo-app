
@extends('layouts.app')

@section('title', 'Audit Log Details')

@section('content')

<div class="container py-5">

    {{-- Page Heading --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>Audit Log Details</h2>

        <a href="{{ route('admin.audits.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Audit Logs
        </a>

    </div>


    {{-- Audit Details --}}
    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered align-middle mb-0">

                    <tbody>

                        <tr>
                            <th width="200">Model</th>
                            <td>
                                {{ $audit->auditable_type }}
                                (#{{ $audit->auditable_id }})
                            </td>
                        </tr>

                        <tr>
                            <th>Event</th>
                            <td>
                                @php
                                    $badge = match($audit->event) {
                                        'created' => 'success',
                                        'updated' => 'primary',
                                        'deleted' => 'danger',
                                        default => 'secondary',
                                    };
                                @endphp

                                <span class="badge bg-{{ $badge }}">
                                    {{ ucfirst($audit->event) }}
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <th>User</th>
                            <td>{{ $audit->user?->name ?? 'System' }}</td>
                        </tr>

                        <tr>
                            <th>IP Address</th>
                            <td>{{ $audit->ip_address ?? 'N/A' }}</td>
                        </tr>

                        <tr>
                            <th>User Agent</th>
                            <td>{{ $audit->user_agent ?? 'N/A' }}</td>
                        </tr>

                        <tr>
                            <th>URL</th>
                            <td class="text-break">
                                {{ $audit->url ?? 'N/A' }}
                            </td>
                        </tr>

                        <tr>
                            <th>Created At</th>
                            <td>
                                {{ $audit->created_at?->format('d M Y h:i A') }}
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    {{-- Old Values and New Values --}}
    <div class="row g-4">

        {{-- Old Values --}}
        <div class="col-md-6">

            <div class="card shadow-sm h-100">

                <div class="card-header">
                    <h5 class="mb-0">Old Values</h5>
                </div>

                <div class="card-body">

                    @if(!empty($audit->old_values))

                        <pre class="mb-0 text-wrap"><code>{{ json_encode(
                            $audit->old_values,
                            JSON_PRETTY_PRINT |
                            JSON_UNESCAPED_UNICODE |
                            JSON_UNESCAPED_SLASHES
                        ) }}</code></pre>

                    @else

                        <p class="text-muted mb-0">No old values available.</p>

                    @endif

                </div>

            </div>

        </div>


        {{-- New Values --}}
        <div class="col-md-6">

            <div class="card shadow-sm h-100">

                <div class="card-header">
                    <h5 class="mb-0">New Values</h5>
                </div>

                <div class="card-body">

                    @if(!empty($audit->new_values))

                        <pre class="mb-0 text-wrap"><code>{{ json_encode(
                            $audit->new_values,
                            JSON_PRETTY_PRINT |
                            JSON_UNESCAPED_UNICODE |
                            JSON_UNESCAPED_SLASHES
                        ) }}</code></pre>

                    @else

                        <p class="text-muted mb-0">No new values available.</p>

                    @endif

                </div>

            </div>

        </div>

    </div>


    {{-- Back Button --}}
    <div class="mt-4">

        <a href="{{ route('admin.audits.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Audit Logs
        </a>

    </div>

</div>

@endsection
