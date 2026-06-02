@extends('dashboard.layouts.main')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8 anim-fade-up"
        style="animation-delay: 0.05s;">
        <div>
            <h1 class="font-display text-3xl font-bold text-slate-900 tracking-tight">Form edit data dosen</h1>
        </div>
    </div>

    <div class="w-full max-w-full bg-white rounded-lg shadow-lg p-6 sm:p-8 anim-fade-up">
        <form action="/dashboard/dosen/edit_data_dosen/{{ $dosen->id }}" method="POST">
            @csrf
            @method('PUT')
            <div class="max-w-2xl space-y-6">
                <div>
                    <label for="kode_dosen" class="block mb-2 text-sm font-medium text-heading">Kode Dosen <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="kode_dosen" name="kode_dosen"
                        class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-lg focus:ring-brand focus:border-brand block w-full px-4 py-3 shadow-xs placeholder:text-body focus:outline-none"
                        placeholder="masukan kode dosen" required value="{{ old('kode_dosen', $dosen->kode_dosen) }}" />
                </div>
                <div>
                    <label for="nama_dosen" class="block mb-2 text-sm font-medium text-heading">Nama Dosen <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="nama_dosen" name="nama_dosen"
                        class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-lg focus:ring-brand focus:border-brand block w-full px-4 py-3 shadow-xs placeholder:text-body focus:outline-none"
                        placeholder="masukan nama dosen" required value="{{ old('nama_dosen', $dosen->nama_dosen) }}" />
                </div>

                <div>
                    <button type="submit"
                        class="text-white bg-blue-500 box-border border border-transparent hover:bg-blue-700 focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-lg text-sm px-5 py-2.5 focus:outline-none transition-colors">
                        Edit!
                    </button>
                </div>

                <div>
                    <a href="/dashboard/dosen/data_dosen"
                        class="inline-block text-white rounded-lg shadow-lg px-4 py-2 bg-slate-500 hover:bg-slate-700">
                        Kembali
                    </a>
                </div>

            </div>
        </form>
    </div>
@endsection
