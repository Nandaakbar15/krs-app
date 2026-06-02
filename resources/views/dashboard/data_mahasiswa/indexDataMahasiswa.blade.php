@extends('dashboard.layouts.main')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8 anim-fade-up"
        style="animation-delay: 0.05s;">
        <div>
            <h1 class="font-display text-3xl font-bold text-slate-900 tracking-tight">Halaman Data Mahasiswa</h1>
        </div>
    </div>

    <h2 class="mb-6 anim-fade-up">
        <a href="/dashboard/mahasiswa/view_form_tambah_data_mahasiswa"
            class="inline-block text-white rounded-lg shadow-lg px-4 py-2 bg-blue-500 hover:bg-blue-700">
            Tambah Data Mahasiswa
        </a>
    </h2>

    <div class="bg-white max-w rounded-lg shadow lg overflow-auto anim-fade-up">
        <div class="px-6 py-4 mt-2">
            <table class="w-full text-sm text-left rtl:text-right text-body">
                <thead class="text-sm text-body bg-neutral-secondary-soft border-b rounded-base border-default">
                    <tr>
                        <th scope="col" class="px-6 py-3 font-medium">
                            ID Mahasiswa
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium">
                            NIM Mahasiswa
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium">
                            Nama Mahasiswa
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium">
                            Prodi
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($mahasiswa as $data)
                        <tr class="bg-neutral-primary border-b border-default">
                            <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                                {{ $data->id }}
                            </th>
                            <td class="px-6 py-4">
                                {{ $data->NIM }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $data->nama_mahasiswa }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $data->prodi->nama_prodi }}
                            </td>
                            <td class="px-6 py-4 space-x-2">
                                <a href="/dashboard/mahasiswa/view_form_edit_data_mahasiswa/{{ $data->id }}"
                                    class="inline-block text-white rounded-lg shadow-lg px-4 py-2 bg-blue-500 hover:bg-blue-700">
                                    Edit
                                </a>

                                <form action="/dashboard/mahasiswa/delete_data_mahasiswa/{{ $data->id }}" class="inline"
                                    method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="inline-block text-white rounded-lg shadow-lg px-4 py-2 bg-red-500 hover:bg-red-700">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="flex justify-center mt-6">
                {{ $mahasiswa->links() }}
            </div>
        </div>
    </div>
@endsection
