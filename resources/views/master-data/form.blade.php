<x-app-layout>

    <x-slot:header>
        {{ $record->exists ? 'Ubah' : 'Tambah' }} {{ $title }}
    </x-slot:header>

    <div class="max-w-2xl mx-auto">

        <x-card>

            <form method="POST"
                  action="{{ $record->exists
                    ? route($resource.'.update', $record)
                    : route($resource.'.store') }}"
                  class="space-y-4">

                @csrf

                @if($record->exists)
                    @method('PUT')
                @endif

                <div>

                    <label>
                        {{ $resource === 'categories' ? 'Nama Kategori' : 'Nama' }}

                        <input type="text"
                               name="name"
                               value="{{ old('name', $record->name) }}"
                               required
                               maxlength="{{ $resource === 'categories' ? 100 : 150 }}">
                    </label>

                    @error('name')
                        <p class="text-sm text-red-600 mt-1">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                @if($resource === 'categories')

                    <div>

                        <label>Deskripsi

                            <textarea name="description"
                                      maxlength="255"
                                      rows="4">{{ old('description', $record->description) }}</textarea>

                        </label>

                        @error('description')
                            <p class="text-sm text-red-600 mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                @elseif($resource === 'suppliers')

                    <label>Telepon

                        <input name="phone"
                               type="tel"
                               value="{{ old('phone', $record->phone) }}"
                               maxlength="40">

                    </label>

                    <label>Alamat

                        <textarea name="address"
                                  maxlength="500">{{ old('address', $record->address) }}</textarea>

                    </label>

                @elseif($resource === 'users')

                    <label>Email

                        <input name="email"
                               type="email"
                               value="{{ old('email', $record->email) }}"
                               required>

                    </label>

                    <label>

                        Kata sandi {{ $record->exists ? 'baru (opsional)' : '' }}

                        <input name="password"
                               type="password"
                               minlength="8"
                               maxlength="72"
                               autocomplete="new-password"
                               @required(!$record->exists)>

                    </label>

                @endif

                <div class="flex gap-3">

                    <button type="submit" class="btn">
                        {{ $record->exists ? 'Simpan Perubahan' : 'Simpan' }}
                    </button>

                    <a class="btn-muted"
                       href="{{ route($resource.'.index') }}">
                        Batal
                    </a>

                </div>

            </form>

        </x-card>

    </div>

</x-app-layout>