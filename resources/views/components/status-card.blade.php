@props([
    'icon',
    'label',
    'value',
    'description',
    'color' => 'primary'
])

<div class="stat-card">

    <div class="stat-icon {{ $color }}">
        <i class="mdi {{ $icon }}"></i>
    </div>

    <div>
        <span>{{ $label }}</span>
        <strong>{{ $value }}</strong>
        <p>{{ $description }}</p>
    </div>

</div>