@extends('layouts.admin')

@section('title', 'Kelola Pariwisata')
@section('page-title', 'Kelola Pariwisata')

@section('content')
    <div class="space-y-6">
        @if (auth()->user()->isSuperAdmin())
            <div class="flex justify-end">
                <a href="{{ route('admin.pariwisata.create') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Tambah Pariwisata
                </a>
            </div>
        @endif

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Pariwisata
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alamat
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kontak
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ulasan
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($pariwisatas as $pariwisata)
                        <tr>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    @if ($pariwisata->primaryImage)
                                        <img src="{{ $pariwisata->primaryImage->image_url }}" alt="{{ $pariwisata->name }}"
                                            class="w-16 h-16 rounded object-cover mr-3">
                                    @else
                                        <div class="w-16 h-16 bg-gray-200 rounded mr-3 flex items-center justify-center">
                                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ $pariwisata->name }}</p>
                                        <p class="text-sm text-gray-500">{{ $pariwisata->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm text-gray-900">{{ Str::limit($pariwisata->address, 50) }}</p>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                <p>{{ $pariwisata->phone ?? '-' }}</p>
                                <p>{{ $pariwisata->email ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm font-semibold">{{ $pariwisata->reviews_count }}</span>
                            </td>
                            <td class="px-6 py-4">
                                @if ($pariwisata->is_active)
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Aktif</span>
                                @else
                                    <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <div class="flex space-x-2">
                                    <a href="{{ route('admin.pariwisata.show', $pariwisata) }}"
                                        class="text-blue-600 hover:text-blue-900">Detail</a>
                                    <a href="{{ route('admin.pariwisata.edit', $pariwisata) }}"
                                        class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                    @if (auth()->user()->isSuperAdmin())
                                        <form action="{{ route('admin.pariwisata.destroy', $pariwisata) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">Tidak ada data pariwisata</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $pariwisatas->links() }}
        </div>
    </div>
@endsection
