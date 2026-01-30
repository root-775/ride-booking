@extends('admin.layout')

@section('title', 'Rides')
@section('heading', 'Rides')

@section('content')
    <div class="card">
        <table class="table table-responsive" id="ridesTable">
            <thead>
            <tr>
                <th>ID</th>
                <th>Status</th>
                <th>Passenger</th>
                <th>Driver</th>
                <th>Pickup</th>
                <th>Destination</th>
                <th>Created</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @forelse($rides as $ride)
                <tr>
                    <td>#{{ $loop->iteration }}</td>
                    <td><span class="badge">{{ $ride->status }}</span></td>
                    <td>
                        @if($ride->passenger)
                            {{ $ride->passenger->name ?? 'Passenger' }} (ID: {{ $ride->passenger->id }})
                        @else
                            —
                        @endif
                    </td>
                    <td>
                        @if($ride->driver)
                            {{ $ride->driver->name ?? 'Driver' }} (ID: {{ $ride->driver->id }})
                        @elseif($ride->claimer)
                            Claimed by {{ $ride->claimer->name ?? 'Driver' }} (ID: {{ $ride->claimer->id }})
                        @else
                            —
                        @endif
                    </td>
                    <td>{{ $ride->pickup_lat }}, {{ $ride->pickup_lng }}</td>
                    <td>{{ $ride->dest_lat }}, {{ $ride->dest_lng }}</td>
                    <td>{{ $ride->created_at?->format('Y-m-d H:i:s') }}</td>
                    <td>
                        <a href="{{ route('admin.rides.show', $ride) }}">View</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">No rides found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $rides->links() }}
        </div>
    </div>
@endsection
