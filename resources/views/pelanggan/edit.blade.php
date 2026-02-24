<x-app-layout>
    <div class="p-8">
        {{-- BREADCRUMB --}}
        <div class="flex items-center text-sm font-semibold">
            <a href="{{ route('pelanggan.index') }}" class="text-gray-500 hover:text-gray-700">Data Pelanggan</a>
            <svg class="w-5 h-5 mx-1 text-gray-400" fill="currentColor" viewBox="0 0 20 20"
                xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd"
                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                    clip-rule="evenodd"></path>
            </svg>
            <span class="text-gray-800">Ubah Data Pelanggan</span>
        </div>

        {{-- PAGE TITLE --}}
        <div class="flex items-center mt-6">
            <a href="{{ route('pelanggan.index') }}" class="flex items-center text-gray-500 hover:text-gray-800">
                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <h1 class="text-3xl font-bold text-gray-800">Ubah Data Pelanggan</h1>
        </div>

        {{-- FORM CARD --}}
        <div class="mt-8 bg-white p-8 rounded-lg shadow-md">
            {{-- UBAH DI SINI: pelanggan.edit menjadi pelanggan.update --}}
            <form method="POST" action="{{ route('pelanggan.update', $customer->id) }}">
                @csrf
                @method('PUT')
                <div class="space-y-6">
                    
                    {{-- ID Pelanggan (Hanya Tampilan) --}}
                    <div>
                        <x-input-label for="id" value="ID Pelanggan" />
                        <x-text-input id="id" class="block mt-1 w-full rounded-xl bg-gray-200 border-transparent text-gray-500 cursor-not-allowed"
                            type="text" name="id" value="{{ $customer->id }}" disabled />
                    </div>

                    {{-- Nama Pelanggan --}}
                    <div>
                        <x-input-label for="name" value="Nama Pelanggan" />
                        <x-text-input id="name"
                            class="block mt-1 w-full rounded-xl bg-gray-100 border-transparent focus:ring-2 focus:ring-blue-500"
                            type="text" name="name" value="{{ old('name', $customer->name) }}" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    {{-- No Telepon (Dengan ltrim pemotong 0) --}}
                    <div>
                        <x-input-label for="phone_number" value="No. Telepon" />
                        <div class="flex mt-1">
                            <span class="inline-flex items-center px-4 rounded-l-xl border border-r-0 border-transparent bg-gray-100 text-gray-500 sm:text-sm">+62</span>
                            <input type="number" name="phone_number" id="phone_number"
                                value="{{ old('phone_number', ltrim($customer->phone_number, '0')) }}"
                                class="block w-full rounded-r-xl bg-gray-100 border-transparent focus:ring-2 focus:ring-blue-500 focus:border-blue-500 placeholder-gray-400" 
                                required />
                        </div>
                        <x-input-error :messages="$errors->get('phone_number')" class="mt-2" />
                    </div>

                    {{-- Submit & Batal --}}
                    <div class="flex justify-end pt-4 space-x-3">
                        <a href="{{ route('pelanggan.index') }}" class="inline-flex justify-center py-3 px-6 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Batal
                        </a>
                        <button type="submit"
                            class="inline-flex justify-center py-3 px-6 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Simpan Perubahan
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>
</x-app-layout>