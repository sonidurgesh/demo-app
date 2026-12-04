
@extends('layouts.app')

@section('title', 'Manage Audit Logs')

@section('content')

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manage Audit Logs</h2>
    </div>

    <div class="card shadow-sm">

        <div class="card-body">

            {{-- Search and Filter --}}
            <form method="GET" action="{{ route('admin.audits.index') }}"
                  class="row g-2 mb-4">

                <div class="col-md-5">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Search model, IP address..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <select name="event" class="form-select">

                        <option value="">All Events</option>

                        <option value="created"
                            @selected(request('event') == 'created')>
                            Created
                        </option>

                        <option value="updated"
                            @selected(request('event') == 'updated')>
                            Updated
                        </option>

                        <option value="deleted"
                            @selected(request('event') == 'deleted')>
                            Deleted
                        </option>

                    </select>
                </div>

                <div class="col-md-4">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Search
                    </button>

                    <a href="{{ route('admin.audits.index') }}"
                       class="btn btn-secondary">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>

                </div>

            </form>


            {{-- Audit Logs Table --}}
            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">

                        <tr>
                            <th width="50">#</th>
                            <th>Model</th>
                            <th>Event</th>
                            <th>User</th>
                            <th>IP Address</th>
                            <th>Time</th>
                            <th width="100">Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($audits as $audit)

                            <tr>

                                <td>
                                    {{ $audits->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ $audit->auditable_type }}
                                    (#{{ $audit->auditable_id }})
                                </td>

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

                                <td>
                                    {{ $audit->user?->name ?? 'System' }}
                                </td>

                                <td>
                                    {{ $audit->ip_address ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $audit->created_at?->format('Y-m-d H:i:s') }}
                                </td>

                                <td>

                                    <a href="{{ route('admin.audits.show', $audit->id) }}"
                                       class="btn btn-info btn-sm"
                                       title="View Details">

                                        <i class="bi bi-eye"></i>

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="bi bi-info-circle"></i>
                                    No audit logs found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- Pagination --}}
            <div class="mt-3">

                {{ $audits->links('pagination::bootstrap-5') }}

            </div>

        </div>

    </div>

</div>

@endsection
