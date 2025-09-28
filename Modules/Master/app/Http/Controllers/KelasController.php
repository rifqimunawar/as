<?php

namespace Modules\Master\Http\Controllers;

use App\Helpers\Fungsi;
use Illuminate\Http\Request;
use Modules\Master\Models\Kelas;
use Modules\Master\Models\Jenjang;
use Modules\Master\Models\Jurusan;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;
use Modules\Master\Http\Requests\KelasRequest;

class KelasController extends Controller
{
  public function index()
  {
    Fungsi::hakAksesRead('/master/kelas');
    $alert = 'Delete Data!';
    $text = "Are you sure you want to delete?";
    confirmDelete($alert, $text);

    $data = Kelas::with(['jurusan', 'jenjang'])->latest()->get();
    $title = 'Data Kelas';
    return view(
      'master::kelas/index',
      [
        'title' => $title,
        'data' => $data,
      ]
    );
  }
  public function create()
  {
    Fungsi::hakAksesCreateEdit('/master/kelas');

    $dataJurusan = Jurusan::all();
    $dataJenjang = Jenjang::all();
    $title = "Tambah Kelas";
    return view(
      'master::kelas/form',
      [
        'title' => $title,
        'dataJurusan' => $dataJurusan,
        'dataJenjang' => $dataJenjang,
      ]
    );
  }
  public function edit($uuid)
  {
    Fungsi::hakAksesCreateEdit('/master/kelas');
    $title = "Update Data Kelas";
    $data = Kelas::where('uuid', $uuid)->firstOrFail();
    $dataJurusan = Jurusan::all();
    $dataJenjang = Jenjang::all();


    return view(
      'master::kelas/form',
      [
        'title' => $title,
        'data' => $data,
        'dataJurusan' => $dataJurusan,
        'dataJenjang' => $dataJenjang,
      ]
    );
  }
  public function store(KelasRequest $request)
  {
    Fungsi::hakAksesStore('/master/kelas');
    $data = $request->validated();

    if ($request->hasFile('img')) {
      $extension = $request->img->getClientOriginalExtension();
      $newFileName = 'nama_gambar_' . now()->format('YmdHis') . '.' . $extension;
      $request->file('img')->move(public_path('img'), $newFileName);
      $data['img'] = $newFileName;
    }
    if ($request->id) {
      $dataModel = Kelas::findOrFail($request->id);
      $data['updated_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Update', $dataModel, $data);
    } else {
      $data['created_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Tambah', new Kelas, $data);
    }
    Alert::success('Success', 'Data berhasil ' . (!empty($request->id) ? 'diupdate' : 'disimpan'));
    return redirect()->route('kelas.index');
  }
  public function destroy($id)
  {
    Fungsi::hakAksesDelete('/master/kelas');
    $data = Kelas::findOrFail($id);
    $data->deleted_by = Auth::user()->username;
    $data->save();
    $data->delete();
    Fungsi::logModelActivity('Hapus', $data);

    Alert::success('Success', 'Data berhasil dihapus!!');
    return redirect()->route('kelas.index');
  }
}
