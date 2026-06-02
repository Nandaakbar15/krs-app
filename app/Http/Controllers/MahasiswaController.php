<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\Prodi;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $username = Auth::user()->name;
        $mahasiswa = Mahasiswa::with('prodi')->paginate(5);

        return view("dashboard.data_mahasiswa.indexDataMahasiswa", [
            'username' => $username,
            'mahasiswa' => $mahasiswa
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $username = Auth::user()->name;
        $prodi = Prodi::all();
        return view("dashboard.data_mahasiswa.tambahDataMahasiswa", [
            'username' => $username,
            'prodi' => $prodi
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'id_prodi' => 'required|exists:tb_prodi,id',
            'NIM' => 'required|string',
            'nama_mahasiswa' => 'required|string'
        ]);

        try {
            DB::beginTransaction();

            Mahasiswa::create($validateData);

            DB::commit();

            return redirect('/dashboard/mahasiswa/data_mahasiswa')->with('success', 'Berhasil menambahkan data');
        } catch(Exception $e) {
            DB::rollBack();

            Log::error('Error : ' . $e->getMessage());

            return back()->withInput()->with('error', 'Error, gagal menambahkan data!');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mahasiswa $mahasiswa)
    {
        $prodi = Prodi::all();
        $username = Auth::user()->name;

        return view("dashboard.data_mahasiswa.editDataMahasiswa", [
            'prodi' => $prodi,
            'mahasiswa' => $mahasiswa,
            'username' => $username
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $validateData = $request->validate([
            'id_prodi' => 'required|exists:tb_prodi,id',
            'NIM' => 'required|string',
            'nama_mahasiswa' => 'required|string'
        ]);

        try {
            DB::beginTransaction();

            $mahasiswa->update($validateData);

            DB::commit();

            return redirect('/dashboard/mahasiswa/data_mahasiswa')->with('success', 'Berhasil mengubah data!');
        } catch(Exception $e) {
            DB::rollBack();

            Log::error('Error : ' . $e->getMessage());

            return back()->withInput()->with('error', 'Error, gagal menambahkan data!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mahasiswa $mahasiswa)
    {
        //
    }
}
