<?php

namespace App\Http\Controllers;

use App\Models\Matakuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Exception;
use App\Models\Dosen;
use App\Models\Prodi;

class MatakuliahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $matakuliah = Matakuliah::with(['dosen', 'prodi'])->paginate(5);
        $username = Auth::user()->name;

        return view("dashboard.data_matakuliah.indexDataMatakuliah", [
            'matakuliah' => $matakuliah,
            'username' => $username
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $username = Auth::user()->name;
        $prodi = Prodi::all();
        $dosen = Dosen::all();

        return view("dashboard.data_matakuliah.tambahDataMatakuliah", [
            'username' => $username,
            'prodi' => $prodi,
            'dosen' => $dosen
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'id_prodi' => 'required|exists:tb_prodi,id',
            'id_dosen' => 'required|exists:tb_dosen,id',
            'kode_matakuliah' => 'required|string',
            'nama_matakuliah' => 'required|string'
        ]);

        try {
            DB::beginTransaction();

            Matakuliah::create($validateData);

            DB::commit();

            return redirect('/dashboard/matakuliah/data_matakuliah')->with('success', 'Berhasil menambahkan data!');
        } catch(Exception $e) {
            DB::rollBack();

            Log::error('Error : ' . $e->getMessage());

            return back()->withInput()->with('error', 'Error, gagal menambahkan data!');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Matakuliah $matakuliah)
    {
        $prodi = Prodi::all();
        $dosen = Dosen::all();
        $username = Auth::user()->name;

        return view('dashboard.data_matakuliah.editDataMatakuliah', [
            'prodi' => $prodi,
            'dosen' => $dosen,
            'username' => $username,
            'matakuliah' => $matakuliah
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Matakuliah $matakuliah)
    {
        $validateData = $request->validate([
            'id_prodi' => 'required|exists:tb_prodi,id',
            'id_dosen' => 'required|exists:tb_dosen,id',
            'kode_matakuliah' => 'required|string',
            'nama_matakuliah' => 'required|string'
        ]);

        try {
            DB::beginTransaction();

            $matakuliah->update($validateData);

            DB::commit();

            return redirect('/dashboard/matakuliah/data_matakuliah')->with('success', 'Berhasil mengubah data!');
        } catch(Exception $e) {
            DB::rollBack();

            Log::error('Error : ' . $e->getMessage());

            return back()->withInput()->with('error', 'Error, gagal mengubah data!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Matakuliah $matakuliah)
    {
        try {
            DB::beginTransaction();

            $matakuliah->delete();

            DB::commit();

            return redirect('/dashboard/matakuliah/data_matakuliah')->with('success', 'Berhasil menghapus data!');
        } catch(Exception $e) {
            DB::rollBack();

            Log::error('Error : ' . $e->getMessage());

            return back()->withInput()->with('error', 'Error, gagal menghapus data!');
        }
    }
}
