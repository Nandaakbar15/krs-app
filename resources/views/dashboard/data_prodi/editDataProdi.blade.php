@extends('dashboard.layouts.main')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8 anim-fade-up"
        style="animation-delay: 0.05s;">
        <div>
            <h1 class="font-display text-3xl font-bold text-slate-900 tracking-tight">Form edit data prodi</h1>
        </div>
    </div>

    <div class="w-full max-w-full bg-white rounded-lg shadow-lg p-6 sm:p-8 anim-fade-up">
        <form action="/dashboard/prodi/edit_data_prodi/{{ $prodi->id }}" method="POST">
            @csrf
            @method('PUT')
            <div class="max-w-2xl space-y-6">
                <div>
                    <label for="kode_prodi" class="block mb-2 text-sm font-medium text-heading">Kode Prodi <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="kode_prodi" name="kode_prodi"
                        class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-lg focus:ring-brand focus:border-brand block w-full px-4 py-3 shadow-xs placeholder:text-body focus:outline-none"
                        placeholder="masukan kode prodi" required value="{{ old('kode_prodi', $prodi->kode_prodi) }}" />
                </div>
                <div>
                    <label for="nama_prodi" class="block mb-2 text-sm font-medium text-heading">Nama Prodi <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="nama_prodi" name="nama_prodi"
                        class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-lg focus:ring-brand focus:border-brand block w-full px-4 py-3 shadow-xs placeholder:text-body focus:outline-none"
                        placeholder="masukan nama prodi" required value="{{ old('nama_prodi', $prodi->nama_prodi) }}" />
                </div>
                <div>
                    <button type="submit"
                        class="text-white bg-blue-500 box-border border border-transparent hover:bg-blue-700 focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-lg text-sm px-5 py-2.5 focus:outline-none transition-colors">
                        Edit!
                    </button>
                </div>

                <div>
                    <a href="/dashboard/prodi/data_prodi"
                        class="inline-block text-white rounded-lg shadow-lg px-4 py-2 bg-slate-500 hover:bg-slate-700">
                        Kembali
                    </a>
                </div>

            </div>
        </form>
    </div>
@endsection
