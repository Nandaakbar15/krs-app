@extends('dashboard.layouts.main')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8 anim-fade-up"
        style="animation-delay: 0.05s;">
        <div>
            <h1 class="font-display text-3xl font-bold text-slate-900 tracking-tight">Form edit data matakuliah</h1>
        </div>
    </div>

    <div class="w-full max-w-full bg-white rounded-lg shadow-lg p-6 sm:p-8 anim-fade-up">
        <form action="/dashboard/matakuliah/edit_data_matakuliah/{{ $matakuliah->id }}" method="POST">
            @csrf
            @method('PUT')
            <div class="max-w-2xl space-y-6">
                <div>
                    <label for="id_prodi" class="block mb-2 text-sm font-medium text-heading">Prodi <span
                            class="text-red-500">*</span></label>
                    <select name="id_prodi" id="id_prodi"
                        class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-lg focus:ring-brand focus:border-brand block w-full px-4 py-3 shadow-xs placeholder:text-body focus:outline-none">
                        <option value="">Pilih Prodi</option>
                        @foreach ($prodi as $item)
                            <option value="{{ $item->id }}"
                                {{ old('id_prodi', $matakuliah->id_prodi) == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_prodi }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="id_dosen" class="block mb-2 text-sm font-medium text-heading">Dosen <span
                            class="text-red-500">*</span></label>
                    <select name="id_dosen" id="id_dosen"
                        class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-lg focus:ring-brand focus:border-brand block w-full px-4 py-3 shadow-xs placeholder:text-body focus:outline-none">
                        <option value="">Pilih Dosen</option>
                        @foreach ($dosen as $item)
                            <option value="{{ $item->id }}"
                                {{ old('id_dosen', $matakuliah->id_dosen) == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_dosen }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="kode_matakuliah" class="block mb-2 text-sm font-medium text-heading">Kode Matakuliah <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="kode_matakuliah" name="kode_matakuliah"
                        class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-lg focus:ring-brand focus:border-brand block w-full px-4 py-3 shadow-xs placeholder:text-body focus:outline-none"
                        placeholder="masukan kode matakuliah" required
                        value="{{ old('kode_matakuliah', $matakuliah->kode_matakuliah) }}" />
                </div>
                <div>
                    <label for="nama_matakuliah" class="block mb-2 text-sm font-medium text-heading">Nama Matakuliah <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="nama_matakuliah" name="nama_matakuliah"
                        class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-lg focus:ring-brand focus:border-brand block w-full px-4 py-3 shadow-xs placeholder:text-body focus:outline-none"
                        placeholder="masukan nama matakuliah" required
                        value="{{ old('nama_matakuliah', $matakuliah->nama_matakuliah) }}" />
                </div>

                <div>
                    <button type="submit"
                        class="text-white bg-blue-500 box-border border border-transparent hover:bg-blue-700 focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-lg text-sm px-5 py-2.5 focus:outline-none transition-colors">
                        Edit!
                    </button>
                </div>

                <div>
                    <a href="/dashboard/matakuliah/data_matakuliah"
                        class="inline-block text-white rounded-lg shadow-lg px-4 py-2 bg-slate-500 hover:bg-slate-700">
                        Kembali
                    </a>
                </div>

            </div>
        </form>
    </div>
@endsection
