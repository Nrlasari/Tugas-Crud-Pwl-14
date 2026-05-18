<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Daftar Buku') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6 flex gap-3 no-print">
                <x-primary-button tag="a" href="{{ route('books.create') }}">Tambah Data Buku</x-primary-button>
                <x-secondary-button onclick="printPDF()">Print PDF</x-secondary-button>
            </div>

            {{-- Area yang akan diprint --}}
            <div id="print-area">
                <div class="text-center mb-4 hidden-screen">
                    <h2 style="font-size:20px; font-weight:bold;">Data Buku</h2>
                    <p style="font-size:13px;">Laporan Data Buku Tahun {{ date('Y') }}</p>
                </div>

                <x-table>
                    <x-slot name="header">
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Tahun</th>
                            <th>Penerbit</th>
                            <th>Kota</th>
                            <th>Cover</th>
                            <th>Kuantitas</th>
                            <th>Kode Rak</th>
                            <th class="no-print">Aksi</th>
                        </tr>
                    </x-slot>

                    @php $num = 1; @endphp
                    @foreach($books as $book)
                        <tr>
                            <td>{{ $num++ }}</td>
                            <td>{{ $book->title }}</td>
                            <td>{{ $book->author }}</td>
                            <td>{{ $book->year }}</td>
                            <td>{{ $book->publisher }}</td>
                            <td>{{ $book->city }}</td>
                            <td>
                                @if($book->cover)
                                    <img src="{{ asset('storage/cover_buku/'.$book->cover) }}" width="80px" alt="Cover"/>
                                @else
                                    <span class="text-gray-400">No image</span>
                                @endif
                            </td>
                            <td>{{ $book->quantity }}</td>
                            <td>{{ $book->bookshelf->code }}-{{ $book->bookshelf->name }}</td>
                            <td class="no-print">
                                <x-primary-button tag="a" href="{{ route('book.edit', $book->id) }}">Edit</x-primary-button>
                                <form action="{{ route('book.destroy', $book->id) }}" method="post" class="inline-block" id="delete-form-{{ $book->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <x-danger-button type="button" onclick="confirmDelete({{ $book->id }})">Hapus</x-danger-button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </x-table>
            </div>
        </div>
    </div>

    <style>
        .hidden-screen { display: none; }

        @media print {
            .no-print { display: none !important; }
            nav { display: none !important; }
            header { display: none !important; }
            .py-12 { padding: 0 !important; }
            .hidden-screen { display: block !important; }
            body { background: white !important; }
        }
    </style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>

<script>
    function printPDF() {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF('l', 'mm', 'a4');

        doc.setFontSize(16);
        doc.setFont('helvetica', 'bold');
        doc.text('Data Buku', doc.internal.pageSize.getWidth() / 2, 15, { align: 'center' });

        doc.setFontSize(10);
        doc.setFont('helvetica', 'normal');
        doc.text('Laporan Data Buku Tahun {{ date("Y") }}', doc.internal.pageSize.getWidth() / 2, 22, { align: 'center' });

        const rows = [];
        @foreach($books as $index => $book)
        rows.push([
            {{ $index + 1 }},
            "{{ addslashes($book->title) }}",
            "{{ addslashes($book->author) }}",
            "{{ $book->year }}",
            "{{ addslashes($book->publisher) }}",
            "{{ addslashes($book->city) }}",
            "{{ $book->quantity }}",
            "{{ $book->bookshelf->code }}-{{ addslashes($book->bookshelf->name) }}"
        ]);
        @endforeach

        doc.autoTable({
            startY: 28,
            head: [['No', 'Judul', 'Penulis', 'Tahun', 'Penerbit', 'Kota', 'Kuantitas', 'Kode Rak']],
            body: rows,
            styles: { fontSize: 9 },
            headStyles: { fillColor: [63, 63, 70] },
        });

        doc.save('data-buku-{{ date("Y") }}.pdf');
    }

    function confirmDelete(id) {
        Swal.fire({
            title: 'Apakah anda yakin?',
            text: 'Data buku akan dihapus permanen!',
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