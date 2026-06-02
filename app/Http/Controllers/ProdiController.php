<?php

namespace App\Http\Controllers;

use App\Models\Prodi;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class ProdiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $prodi = Prodi::paginate(5);
        $username = Auth::user()->name;

        return view("dashboard.data_prodi.indexDataProdi", [
            'username' => $username,
            'prodi' => $prodi
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $username = Auth::user()->name;
        return view("dashboard.data_prodi.tambahDataProdi", [
            'username' => $username
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'nama_prodi' => 'required|string',
            'kode_prodi' => 'required|string'
        ]);

        try {
            DB::beginTransaction();

            Prodi::create($validateData);

            DB::commit();

            return redirect('/dashboard/prodi/data_prodi')->with('success', 'Berhasil menambahkan data!');
        } catch(Exception $e) {
            DB::rollBack();

            Log::error('Error : ' . $e->getMessage());

            return back()->withInput()->with('error', 'Error, gagal menambahkan data!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Prodi $prodi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Prodi $prodi)
    {
        $username = Auth::user()->name;
        return view("dashboard.data_prodi.editDataProdi", [
            'username' => $username,
            'prodi' => $prodi
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Prodi $prodi)
    {
        $validateData = $request->validate([
            'nama_prodi' => 'required|string',
            'kode_prodi' => 'required|string'
        ]);

        try {
            DB::beginTransaction();

            $prodi->update($validateData);

            DB::commit();

            return redirect('/dashboard/prodi/data_prodi')->with('success', 'Berhasil mengubah data!');
        } catch(Exception $e) {
            DB::rollBack();

            Log::error('Error : ' . $e->getMessage());

            return back()->withInput()->with('error', 'Error, gagal mengubah data!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Prodi $prodi)
    {
        try {
            DB::beginTransaction();

            $prodi->delete();

            DB::commit();

            return redirect('/dashboard/prodi/data_prodi')->with('success', 'Berhasil menghapus data!');
        } catch(Exception $e) {
            DB::rollBack();

            Log::error('Error : ' . $e->getMessage());

            return back()->withInput()->with('error', 'Error, terjadi kesalahan pada sistem!');
        }
    }
}
