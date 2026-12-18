@php
    // $current : 1 = Commande, 2 = Paiement, 3 = Validation
    $labels = [1 => 'Commande', 2 => 'Paiement', 3 => 'Validation'];
@endphp

<div class="steps">
    @foreach ($labels as $n => $label)
        <div class="step {{ $n < $current ? 'done' : '' }} {{ $n === $current ? 'current' : '' }}">
            <span class="step-dot">{{ $n < $current ? '✓' : $n }}</span>
            <span>{{ $label }}</span>
        </div>
        @if ($n < 3)<div class="step-bar"></div>@endif
    @endforeach
</div>