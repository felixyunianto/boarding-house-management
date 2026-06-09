@extends('layouts.tenant-owner')

@section('title', 'Settings')

@section('page_title', 'Settings')

@section('page_description')
    Kelola pengaturan kos dan billing.
@endsection

@section('content')

<form
    method="POST"
    action="{{ route('tenant-owner.settings.update', [
        'tenant' => request()->route('tenant')
    ]) }}">

    @csrf
    @method('PUT')

    <div class="settings-grid">

        <div class="settings-section">

            <div class="settings-section-header">
                <h3>Informasi Kos</h3>
                <p>Informasi utama kos dan identitas tenant.</p>
            </div>

            <div class="form-grid">

                <div class="form-group form-grid-full">
                    <label for="name">Nama Kos</label>

                    <div class="input-wrapper @error('name') input-error @enderror">
                        <i class="mdi mdi-home-city-outline"></i>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $tenantData->name) }}">
                    </div>

                    @error('name')
                        <span class="text-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group form-grid-full">
                    <label for="address">Alamat</label>

                    <div class="input-wrapper textarea-wrapper @error('address') input-error @enderror">
                        <textarea
                            id="address"
                            name="address"
                            placeholder="Masukkan alamat kos">{{ old('address', $tenantData->address) }}</textarea>
                    </div>

                    @error('address')
                        <span class="text-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Subdomain</label>

                    <div class="input-static">
                        {{ $tenantData->subdomain }}.jagacost.test
                    </div>
                </div>

                <div class="form-group">
                    <label>Status</label>

                    <div class="input-static">
                        <span class="badge {{ $tenantData->status === 'active' ? 'success' : 'danger' }}">
                            {{ $tenantData->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                </div>

            </div>

        </div>

        <!-- <div class="settings-section">

            <div class="settings-section-header">
                <h3>Pengaturan Billing</h3>
                <p>Atur generate dan jatuh tempo tagihan otomatis.</p>
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label for="billing_generate_day">
                        Tanggal Generate Tagihan
                    </label>

                    <div class="input-wrapper @error('billing_generate_day') input-error @enderror">
                        <i class="mdi mdi-calendar-refresh-outline"></i>

                        <input
                            type="number"
                            min="1"
                            max="31"
                            id="billing_generate_day"
                            name="billing_generate_day"
                            value="{{ old('billing_generate_day', $tenantData->billing_generate_day) }}">
                    </div>

                    @error('billing_generate_day')
                        <span class="text-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="billing_due_day">
                        Tanggal Jatuh Tempo
                    </label>

                    <div class="input-wrapper @error('billing_due_day') input-error @enderror">
                        <i class="mdi mdi-calendar-clock-outline"></i>

                        <input
                            type="number"
                            min="1"
                            max="31"
                            id="billing_due_day"
                            name="billing_due_day"
                            value="{{ old('billing_due_day', $tenantData->billing_due_day) }}">
                    </div>

                    @error('billing_due_day')
                        <span class="text-error">{{ $message }}</span>
                    @enderror
                </div>

            </div>

        </div> -->

        <!-- <div class="settings-section">

            <div class="settings-section-header">
                <h3>Rekening Pembayaran</h3>
                <p>Digunakan untuk pembayaran manual penghuni.</p>
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label for="bank_name">Nama Bank</label>

                    <div class="input-wrapper @error('bank_name') input-error @enderror">
                        <i class="mdi mdi-bank-outline"></i>

                        <input
                            type="text"
                            id="bank_name"
                            name="bank_name"
                            value="{{ old('bank_name', $tenantData->bank_name) }}">
                    </div>

                    @error('bank_name')
                        <span class="text-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="bank_account_name">
                        Nama Pemilik Rekening
                    </label>

                    <div class="input-wrapper @error('bank_account_name') input-error @enderror">
                        <i class="mdi mdi-account-outline"></i>

                        <input
                            type="text"
                            id="bank_account_name"
                            name="bank_account_name"
                            value="{{ old('bank_account_name', $tenantData->bank_account_name) }}">
                    </div>

                    @error('bank_account_name')
                        <span class="text-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group form-grid-full">
                    <label for="bank_account_number">
                        Nomor Rekening
                    </label>

                    <div class="input-wrapper @error('bank_account_number') input-error @enderror">
                        <i class="mdi mdi-credit-card-outline"></i>

                        <input
                            type="text"
                            id="bank_account_number"
                            name="bank_account_number"
                            value="{{ old('bank_account_number', $tenantData->bank_account_number) }}">
                    </div>

                    @error('bank_account_number')
                        <span class="text-error">{{ $message }}</span>
                    @enderror
                </div>

            </div>

        </div> -->

    </div>

    <div class="settings-footer">
        <x-button
            type="submit"
            icon="mdi-content-save-outline">

            Simpan Pengaturan

        </x-button>
    </div>

</form>

@endsection