@php
    $map = [
        'pending' => 'b-gray',
        'awaiting_validation' => 'b-warn',
        'confirmed' => 'b-ok',
        'rejected' => 'b-danger',
        'shipped' => 'b-info',
        'delivered' => 'b-accent',
        'cancelled' => 'b-gray',
    ];
@endphp

<span class="badge {{ $map[$order->status] ?? 'b-gray' }}">{{ $order->statusLabel() }}</span>