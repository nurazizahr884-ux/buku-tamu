<?php

namespace App\Http\Controllers;

use App\Models\BukuTamu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BukuTamuController extends Controller
{

    public function index()
{
    $data = BukuTamu::orderBy('created_at', 'asc')->paginate(3); 
    return response()->json($data);

     $user = auth()->user();
        return view('dashboard', compact('user'));
}

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'instansi' => 'required',
            'keperluan' => 'required',
            'kontak' => 'required'
        ]);

        $now = new \DateTime();
        $tanggal = $now->format('Y-m-d H:i:s');  

        $timestamp = strtotime($tanggal);

        $hariInggris = date("l", $timestamp);

        $hariIndonesia = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu'
        ];

        $hari = $hariIndonesia[$hariInggris] ?? 'Hari tidak diketahui';

        $BukuTamu = BukuTamu::create([
            'nama' => $request->nama,
            'instansi' => $request->instansi,
            'keperluan' => $request->keperluan,
            'kontak' => $request->kontak,
            'tanggal' => $tanggal, 
            'hari' => $hari,
            'jenis_kelamin' => $request->jenis_kelamin       
        ]);

        return [
            "status" => 1,
            "data" => $BukuTamu
        ];
    }

    public function show(BukuTamu $BukuTamu)
    {
        return [
            "status" => 1,
            "data" => $BukuTamu
        ];
    }

    public function update(Request $request, $id)
    {
        $BukuTamu =BukuTamu::find($id); 

        if (!$BukuTamu) {
            return [
                "status" => 0,
                "msg" => "BukuTamu not found"
            ];
        }

        $BukuTamu->nama = $request->nama;
        $BukuTamu->instansi = $request->instansi;
        $BukuTamu->keperluan = $request->keperluan;
        $BukuTamu->kontak = $request->kontak;
        $BukuTamu->jenis_kelamin = $request->jenis_kelamin;
        $BukuTamu->tanggal;
        $BukuTamu->hari;

        $BukuTamu->save(); 

        return [
            "status" => 1,
            "data" => $BukuTamu,
            "msg" => "BukuTamu updated successfully"
        ];
    }

    public function destroy($id)
    {
         $BukuTamu = BukuTamu::find($id);

        if (!$BukuTamu) {
            return [
                "status" => 0,
                "msg" => "BukuTamu not found"
            ];
        }

        $BukuTamu->delete(); 

        return [
            "status" => 1,
            "data" => [],
            "msg" => "BukuTamu deleted successfully"
        ];

    }

    public function statistik()
    {
        $perHari = BukuTamu::select('hari', DB::raw('count(*) as total'))
            ->groupBy('hari')
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
            ->get();

        $perJenisKelamin = BukuTamu::select('jenis_kelamin', DB::raw('count(*) as total'))
            ->groupBy('jenis_kelamin')
            ->get();
            
        $perKeperluan = BukuTamu::select('keperluan', DB::raw('count(*) as total'))
            ->groupBy('keperluan')
            ->get();

        return response()->json([
            'perHari' => $perHari,
            'perJenisKelamin' => $perJenisKelamin,
            'perKeperluan' => $perKeperluan
        ]);
    }

}
