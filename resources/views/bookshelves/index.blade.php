<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Daftar Rak Buku') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <x-primary-button tag="a" href="{{ route('bookshelves.create') }}">Tambah Rak Buku</x-primary-button>
            </div>

            <x-table>
                <x-slot name="header">
                    <tr>
                        <th>#</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Aksi</th>
                    </tr>
                </x-slot>

                @php $num = 1; @endphp
                @foreach($bookshelves as $shelf)
                    <tr>
                        <td>{{ $num++ }}</td>
                        <td>{{ $shelf->code }}</td>
                        <td>{{ $shelf->name }}</td>
                        <td>
                            <x-primary-button tag="a" href="{{ route('bookshelves.edit', $shelf->id) }}">Edit</x-primary-button>
                            <form action="{{ route('bookshelves.destroy', $shelf->id) }}" method="post" class="inline-block" id="delete-form-{{ $shelf->id }}">
                                @csrf
                                @method('DELETE')
                                <x-danger-button type="button" onclick="confirmDelete({{ $shelf->id }})">Hapus</x-danger-button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </x-table>
        </div>
    </div>

    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Apakah anda yakin?',
                text: 'Data rak buku akan dihapus permanen!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
</x-app-layout>