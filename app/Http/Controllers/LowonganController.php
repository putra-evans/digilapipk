<?php

namespace App\Http\Controllers;

use App\Models\Lamar;
use App\Models\Sumber;
use Illuminate\Http\Request;
use App\Models\InformasiLowongan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Console\View\Components\Info;

class LowonganController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = InformasiLowongan::latest()->get();
        return view('dashboard.admin.pekerjaan_data', [
            'sub_title' => 'Data Pekerjaan',
            'title' => 'Data',
            'data' => $data
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {



        $validated = $request->validate([
            'pemberi_id' => 'required|numeric',
            'informasi' => 'required|min:5|max:255',
            'perusahaan' => 'required|max:255',
            'salary' => 'required',
            'bidang' => 'required',
            'jurusan' => 'required',
            'jenis_lowongan' => 'required',
            'pendidikan' => 'required',
            'pengalaman' => 'required',
            'keterampilan' => 'required',
            'jenis_kelamin' => 'required',
            'lokasi' => 'required|max:255',

            'deskripsi' => 'required',

            'tgl_buka' => 'required|date',
            'tgl_tutup' => 'required|date|after_or_equal:tgl_buka',

            'foto' => 'required|image|mimes:jpg,jpeg,png,webp|max:3072'
        ],[
            'informasi.required' => 'Judul lowongan wajib diisi',
            'informasi.min' => 'Judul lowongan minimal 5 karakter',

            'perusahaan.required' => 'Nama perusahaan wajib diisi',

            'salary.required' => 'Salary wajib diisi',

            'bidang.required' => 'Bidang pekerjaan harus dipilih',

            'jurusan.required' => 'Jurusan wajib diisi',

            'jenis_lowongan.required' => 'Jenis lowongan wajib dipilih',

            'pendidikan.required' => 'Pendidikan wajib diisi',

            'pengalaman.required' => 'Pengalaman wajib diisi',

            'keterampilan.required' => 'Keterampilan wajib diisi',

            'jenis_kelamin.required' => 'Jenis kelamin harus dipilih',

            'lokasi.required' => 'Lokasi wajib diisi',
            'deskripsi.required' => 'Deskripsi wajib diisi',

            'tgl_buka.required' => 'Tanggal buka wajib diisi',

            'tgl_tutup.after_or_equal' => 'Tanggal tutup harus setelah tanggal buka',

            'foto.required' => 'Foto wajib diupload',
            'foto.max' => 'Ukuran foto maksimal 3MB',
        ]);


        // upload foto
        $foto = $request->file('foto');
        $foto->storeAs('public/informasi-lowongan', $foto->hashName());
        InformasiLowongan::withoutSyncingToSearch(function () use ($request, $foto) {

            InformasiLowongan::create([
                'pemberi_informasi_id' => $request->pemberi_id,
                'judul_lowongan' => $request->informasi,
                'perusahaan' => $request->perusahaan,
                'salary' => $request->salary,
                'bidang' => $request->bidang,
                'jurusan' => $request->jurusan,
                'jenis_lowongan' => $request->jenis_lowongan,
                'pendidikan' => $request->pendidikan,
                'pengalaman' => $request->pengalaman,
                'keterampilan' => $request->keterampilan,
                'jenis_kelamin' => $request->jenis_kelamin,
                'deskripsi' => $request->deskripsi,
                'tgl_buka' => $request->tgl_buka,
                'tgl_tutup' => $request->tgl_tutup,
                'verifikasi' => 0,
                'status_lowongan' => 0,
                'lokasi' => $request->lokasi,
                'foto_lowongan' => $foto->hashName(),
            ]);

        });

        Sumber::create([
            'pemberi_informasi_id' => $request->pemberi_id,
            'pemangku_kepentingan_id' => $request->pemberi_id,
            'tgl_buka' => $request->tgl_buka,
            'tgl_tutup' => $request->tgl_tutup,
        ]);


        if ($request->pemberi_id == 2) {
            return redirect('/lowongan')->with('success', 'Data Berhasil Disimpan!');
        } else {
            return redirect('/lowongan-data')->with('success', 'Data Berhasil Disimpan!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(String $id)
    {
        $data = InformasiLowongan::where('id_informasi_lowongan', $id)->first();
        return view('dashboard.admin.detail_informasi_lowongan', [
            'sub_title' => 'Data Informasi Lowongan',
            'title' => 'Data',
            'data' => $data
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'foto' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        $data = InformasiLowongan::where('id_informasi_lowongan', $id)->first();
        // dd($data->verifikasi);

        if($request->hasFile('foto')){

            $foto = $request->file('foto');
            $foto->storeAs('public/informasi-lowongan', $foto->hashName());
            Storage::delete('public/informasi-lowongan/'. $data->foto_lowongan);

            InformasiLowongan::where('id_informasi_lowongan', $id)->update([
                'judul_lowongan' => $request->informasi,
                'perusahaan' => $request->perusahaan,
                'salary' => $request->salary,
                'bidang' => $request->bidang,
                'jurusan' => $request->jurusan,
                'jenis_lowongan' => $request->jenis_lowongan,
                'pendidikan' => $request->pendidikan,
                'pengalaman' => $request->pengalaman,
                'keterampilan' => $request->keterampilan,
                'tgl_buka' => $request->tgl_buka,
                'tgl_tutup' => $request->tgl_tutup,
                'lokasi' => $request->lokasi,
                'foto_lowongan' => $foto->hashName(),
            ]);
        }else{
            InformasiLowongan::where('id_informasi_lowongan', $id)->update([
                'judul_lowongan' => $request->informasi,
                'perusahaan' => $request->perusahaan,
                'salary' => $request->salary,
                'bidang' => $request->bidang,
                'jurusan' => $request->jurusan,
                'jenis_lowongan' => $request->jenis_lowongan,
                'pendidikan' => $request->pendidikan,
                'pengalaman' => $request->pengalaman,
                'lokasi' => $request->lokasi,
                'tgl_buka' => $request->tgl_buka,
                'tgl_tutup' => $request->tgl_tutup,
                'keterampilan' => $request->keterampilan
            ]);
        }

        return redirect('/lowongan/' . $id)->with('success', 'Data Berhasil Disimpan!');
    }

    public function verifikasiLowongan(Request $request, $id){

        // $data = InformasiLowongan::where('id_informasi_lowongan', $id)->first();

        InformasiLowongan::where('id_informasi_lowongan', $id)->update([
            'verifikasi' => $request->verifikasi,
         ]);

        return redirect('/lowongan/' . $id)->with('success', 'Data Berhasil Diverifikasi!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = InformasiLowongan::where('id_informasi_lowongan', $id)->first();
        Storage::delete('public/informasi-lowongan/'. $data->foto);
        InformasiLowongan::where('id_informasi_lowongan', $id)->delete();
        if(isset($data->id_informasi_lowongan)){
            Lamar::where('id_informasi', $data->id_informasi_lowongan)->delete();
        }
        return redirect('/lowongan')->with('success', 'Data Berhasil Dihapus!');
    }

    // public function search(Request $request){
    //     $data = InformasiLowongan::search('search')->get();


    // }

}
