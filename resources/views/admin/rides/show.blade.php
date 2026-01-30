@extends('admin.layout')

@section('title', 'Ride #' . $ride->id)
@section('heading', 'Ride #' . $ride->id)

@section('content')
    <div class="card" style="margin-bottom: 12px;">
        <div style="display:flex; justify-content: space-between; align-items: center; gap: 10px;">
            <div>
                <div class="muted">Status</div>
                <div style="margin-top:6px;">
                    <span class="badge">{{ $ride->status }}</span>
                </div>
            </div>
            <div class="muted">
                Created: {{ $ride->created_at?->format('Y-m-d H:i:s') }}<br>
                Updated: {{ $ride->updated_at?->format('Y-m-d H:i:s') }}
            </div>
        </div>
    </div>

    <div class="grid">
        <div class="card">
            <h3 style="margin-top:0;">People</h3>

            <div class="kv">
                <div class="muted">Passenger</div>
                <div>
                    @if($ride->passenger)
                        {{ $ride->passenger->name ?? 'Passenger' }} (ID: {{ $ride->passenger->id }})
                    @else
                        —
                    @endif
                </div>
            </div>

            <div class="kv">
                <div class="muted">Approved Driver</div>
                <div>
                    @if($ride->driver)
                        {{ $ride->driver->name ?? 'Driver' }} (ID: {{ $ride->driver->id }})
                    @else
                        —
                    @endif
                </div>
            </div>

            <div class="kv">
                <div class="muted">Claimed By</div>
                <div>
                    @if($ride->claimer)
                        {{ $ride->claimer->name ?? 'Driver' }} (ID: {{ $ride->claimer->id }})
                        @if($ride->claimed_at)
                            <div class="muted"><small>Claimed at: {{ $ride->claimed_at->format('Y-m-d H:i:s') }}</small></div>
                        @endif
                    @else
                        —
                    @endif
                </div>
            </div>

            <div class="kv">
                <div class="muted">Approved At</div>
                <div>
                    {{ $ride->approved_at ? $ride->approved_at->format('Y-m-d H:i:s') : '—' }}
                </div>
            </div>
        </div>

        <div class="card">
            <h3 style="margin-top:0;">Route</h3>

            <div class="kv">
                <div class="muted">Pickup</div>
                <div>{{ $ride->pickup_lat }}, {{ $ride->pickup_lng }}</div>
            </div>

            <div class="kv">
                <div class="muted">Destination</div>
                <div>{{ $ride->dest_lat }}, {{ $ride->dest_lng }}</div>
            </div>
        </div>

        <div class="card" style="grid-column: 1 / -1;">
            <h3 style="margin-top:0;">Completion</h3>

            <div class="kv">
                <div class="muted">Passenger Completed At</div>
                <div>{{ $ride->passenger_completed_at ? $ride->passenger_completed_at->format('Y-m-d H:i:s') : '—' }}</div>
            </div>

            <div class="kv">
                <div class="muted">Driver Completed At</div>
                <div>{{ $ride->driver_completed_at ? $ride->driver_completed_at->format('Y-m-d H:i:s') : '—' }}</div>
            </div>

            <div class="kv">
                <div class="muted">Fully Completed At</div>
                <div>{{ $ride->completed_at ? $ride->completed_at->format('Y-m-d H:i:s') : '—' }}</div>
            </div>
        </div>
    </div>

    <div style="margin-top: 12px;">
        <a href="{{ route('admin.rides.index') }}">&larr; Back to rides</a>
    </div>
@endsection
