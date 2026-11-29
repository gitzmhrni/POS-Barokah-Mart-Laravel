<x-app-layout>
    <x-slot:header>{{ $record->exists ? 'Ubah' : 'Tambah' }} {{ strtolower($title) }}</x-slot:header>
    <x-card class="max-w-xl">
        <form method="POST" action="{{ $record->exists ? route($resource.'.update', $record) : route($resource.'.store') }}" class="grid gap-4">
            @csrf
            @if($record->exists) @method('PUT') @endif
            <label>Nama<input name="name" value="{{ old('name', $record->name) }}" required maxlength="150"></label>
            @if($resource === 'categories')
    <label>Deskripsi
        <textarea name="description" maxlength="500">{{ old('description', $record->description) }}</textarea>
    </label>
@elseif($resource === 'suppliers')
                <label>Telepon<input name="phone" type="tel" value="{{ old('phone', $record->phone) }}" maxlength="40"></label>
                <label>Alamat<textarea name="address" maxlength="500">{{ old('address', $record->address) }}</textarea></label>
            @elseif($resource === 'users')
                <label>Email<input name="email" type="email" value="{{ old('email', $record->email) }}" required></label>
                <label>Kata sandi {{ $record->exists ? 'baru (opsional)' : '' }}<input name="password" type="password" minlength="8" maxlength="72" autocomplete="new-password" @required(!$record->exists)></label>
            @endif
            <div class="flex gap-3"><button class="btn">Simpan</button><a class="btn-muted" href="{{ route($resource.'.index') }}">Batal</a></div>
        </form>
    </x-card>
</x-app-layout>
