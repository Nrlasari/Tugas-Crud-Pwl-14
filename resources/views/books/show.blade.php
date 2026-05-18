<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Detail Buku') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6" id="print-area">
                
                <div class="text-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">DATA BUKU</h2>
                    <p class="text-gray-500 text-sm">{{ config('app.name') }}</p>
                </div>

                <div class="flex justify-center mb-6">
                    @if($book->cover)
                        <img src="{{ asset('storage/cover_buku/'.$book->cover) }}" width="150px" alt="Cover"/>
                    @else
                        <div class="w-32 h-40 bg-gray-200 flex items-center justify-center text-gray-400">No Cover</div>
                    @endif
                </div>

                <table class="w-full text-sm text-gray-700 dark:text-gray-300">
                    <tr class="border-b border-gray-200 dark:border-gray-700">
                        <td class="py-2 font-semibold w-40">Judul</td>
                        <td class="py-2">: {{ $book->title }}</td>
                    </tr>
                    <tr class="border-b border-gray-200 dark:border-gray-700">
                        <td class="py-2 font-semibold">Penulis</td>
                        <td class="py-2">: {{ $book->author }}</td>
                    </tr>
                    <tr class="border-b border-gray-200 dark:border-gray-700">
                        <td class="py-2 font-semibold">Tahun Terbit</td>
                        <td class="py-2">: {{ $book->year }}</td>
                    </tr>
                    <tr class="border-b border-gray-200 dark:border-gray-700">
                        <td class="py-2 font-semibold">Penerbit</td>
                        <td class="py-2">: {{ $book->publisher }}</td>
                    </tr>
                    <tr class="border-b border-gray-200 dark:border-gray-700">
                        <td class="py-2 font-semibold">Kota Terbit</td>
                        <td class="py-2">: {{ $book->city }}</td>
                    </tr>
                    <tr class="border-b border-gray-200 dark:border-gray-700">
                        <td class="py-2 font-semibold">Jumlah Buku</td>
                        <td class="py-2">: {{ $book->quantity }}</td>
                    </tr>
                    <tr class="border-b border-gray-200 dark:border-gray-700">
                        <td class="py-2 font-semibold">Kategori Rak</td>
                        <td class="py-2">: {{ $book->bookshelf->code }}-{{ $book->bookshelf->name }}</td>
                    </tr>
                </table>

                <div class="mt-6 text-right text-sm text-gray-400">
                    Ditambahkan: {{ $book->created_at->format('d/m/Y H:i') }}
                </div>
            </div>

            <div class="mt-6 flex gap-4 px-6 no-print">
                <x-secondary-button tag="a" href="{{ route('book') }}">Kembali</x-secondary-button>
                <x-primary-button onclick="printPDF()">Print PDF</x-primary-button>
            </div>
        </div>
    </div>

    <style>
        @media print {
            .no-print { display: none !important; }
            header { display: none !important; }
            nav { display: none !important; }
            body { background: white !important; }
        }
    </style>

    <script>
        function printPDF() {
            window.print();
        }

        @if(session('new_book'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Buku berhasil ditambahkan! Apakah ingin mencetak data buku?',
                showCancelButton: true,
                confirmButtonText: 'Ya, Print PDF!',
                cancelButtonText: 'Nanti saja',
                confirmButtonColor: '#4f46e5',
            }).then((result) => {
                if (result.isConfirmed) {
                    printPDF();
                }
            });
        @endif
    </script>
</x-app-layout>