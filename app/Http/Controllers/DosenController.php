<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class DosenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $username = Auth::user()->name;
        $dosen = Dosen::paginate(5);
        return view("dashboard.data_dosen.indexDataDosen", [
            'dosen' => $dosen,
            'username' => $username
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $username = Auth::user()->name;
        return view("dashboard.data_dosen.tambahDataDosen", [
            'username' => $username
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'kode_dosen' => 'required|string',
            'nama_dosen' => 'required|string'
        ]);

        try {
            DB::beginTransaction();

            Dosen::create($validateData);

            DB::commit();

            return redirect('/dashboard/dosen/data_dosen')->with('success', 'Berhasil menambahkan data!');
        } catch(Exception $e) {
            DB::rollBack();

            Log::error("Error : " . $e->getMessage());

            return back()->withInput()->with('error', 'Error, gagal menambahkan data!');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dosen $dosen)
    {
        $username = Auth::user()->name;
        return view("dashboard.data_dosen.editDataDosen", [
            'dosen' => $dosen,
            'username' => $username
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dosen $dosen)
    {
        $validateData = $request->validate([
            'kode_dosen' => 'required|string',
            'nama_dosen' => 'required|string'
        ]);

        try {
            DB::beginTransaction();

            $dosen->update($validateData);

            DB::commit();

            return redirect('/dashboard/dosen/data_dosen')->with('success', 'Berhasil mengubah data!');
        } catch(Exception $e) {
            DB::rollBack();

            Log::error('Error : ' . $e->getMessage());

            return back()->withInput()->with('error', 'Error, gagal mengubah data!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dosen $dosen)
    {
        try {
            DB::beginTransaction();

            $dosen->delete();

            DB::commit();

            return redirect('/dashboard/dosen/data_dosen')->with('success', 'Berhasil menghapus data!');
        } catch(Exception $e) {
            DB::rollBack();

            Log::error('Error : ' . $e->getMessage());

            return back()->withInput()->with('error', 'Error, terjadi kesalahan pada sistem!');
        }
    }
}
