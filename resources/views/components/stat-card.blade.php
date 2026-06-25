@props([
    'color' => 'blue',
    'label' => '',
    'value' => '',
    'sub' => '',
    'id' => null,
    'small' => false,
])

<div class="stat-card {{ $color }}">
    <div class="stat-card-inner">
        <div>
            <div class="stat-card-label">{{ $label }}</div>
            <div class="stat-card-value {{ $small ? 'stat-card-value--sm' : '' }}"
                @if ($id) id="{{ $id }}" @endif>
                {{ $value }}
            </div>
            @if ($sub)
                <div class="stat-card-sub">{{ $sub }}</div>
            @endif
        </div>
        <div class="stat-card-icon">
            {{ $slot }}
        </div>
    </div>
</div>
