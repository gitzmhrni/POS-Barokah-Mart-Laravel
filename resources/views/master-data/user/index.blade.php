<x-app-layout>
    <x-slot:header>Akun kasir</x-slot:header>
    <a class="btn" href="{{ route('users.create') }}">Tambah kasir</a>
    <x-card>
        <div class="table-wrap"><table><thead><tr><th>Nama</th><th>Email</th><th>Aksi</th></tr></thead><tbody>
            @forelse($users as $user)
                <tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td><div class="flex gap-3"><a class="link" href="{{ route('users.edit', $user) }}">Ubah</a><x-delete :action="route('users.destroy', $user)" /></div></td></tr>
            @empty<tr><td colspan="3">Belum ada akun kasir.</td></tr>@endforelse
        </tbody></table></div><div class="mt-4">{{ $users->links() }}</div>
    </x-card>
</x-app-layout>
