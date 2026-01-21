<x-layouts.admin title="Edit Tipe Pembayaran">
    <div class="container mx-auto p-10">
        <div class="mb-6">
            <h1 class="text-3xl font-semibold">Edit Tipe Pembayaran</h1>
        </div>

        <div class="card bg-base-100 shadow-xl max-w-2xl">
            <div class="card-body">
                <form action="{{ route('admin.payment-types.update', $paymentType->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-control w-full mb-4">
                        <label class="label">
                            <span class="label-text font-semibold">Nama Tipe Pembayaran <span class="text-red-500">*</span></span>
                        </label>
                        <input 
                            type="text" 
                            name="nama" 
                            placeholder="Contoh: Transfer Bank, E-Wallet, Cash" 
                            class="input input-bordered w-full @error('nama') input-error @enderror" 
                            value="{{ old('nama', $paymentType->nama) }}"
                            required
                        >
                        @error('nama')
                        <label class="label">
                            <span class="label-text-alt text-error">{{ $message }}</span>
                        </label>
                        @enderror
                    </div>

                    <div class="flex gap-2 mt-6">
                        <button type="submit" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            Update
                        </button>
                        <a href="{{ route('admin.payment-types.index') }}" class="btn btn-ghost">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.admin>
