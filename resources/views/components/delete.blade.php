@props(['action', 'label' => 'Hapus'])
<form method="POST" action="{{ $action }}" class="inline" onsubmit="return confirm('Lanjutkan tindakan ini?')">
    @csrf
    @method('DELETE')
    <button class="danger" type="submit">{{ $label }}</button>
</form>
