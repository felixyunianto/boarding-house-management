@props([
'id' => 'modal',
'title' => 'Modal',
'size' => 'md',

'primaryText' => 'Save',
'primaryOnclick' => '',

'secondaryText' => 'Cancel',
'secondaryOnclick' => '',
])

@php
$sizes = [
'sm' => 'modal-sm',
'md' => 'modal-md',
'lg' => 'modal-lg',
];

$secondaryAction = $secondaryOnclick ?: "closeModal('{$id}')";
@endphp

<div
    id="{{ $id }}"
    class="modal">
    <div
        class="modal-overlay"
        onclick="closeModal('{{ $id }}')">
    </div>

    <div class="modal-content {{ $sizes[$size] ?? 'modal-md' }}">
        <div class="modal-header">
            <div>
                <h3 class="modal-title">
                    {{ $title }}
                </h3>
            </div>
            <button
                type="button"
                class="modal-close"
                onclick="closeModal('{{ $id }}')">

                <i class="mdi mdi-close"></i>
            </button>
        </div>
        <div class="modal-body">

            {{ $slot }}

        </div>
        <div class="modal-footer">
            <x-button
                type="button"
                class="modal-secondary-btn"
                variant='secondary'
                onclick="{{ $secondaryAction }}">
                {{ $secondaryText }}
            </x-button>
            <x-button
                type="button"
                class="modal-primary-btn"
                onclick="{{ $primaryOnclick }}">
                {{ $primaryText }}
            </x-button>
        </div>
    </div>
</div>