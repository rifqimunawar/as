<?php

namespace Modules\Master\Http\Controllers;

use App\Helpers\Fungsi;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Master\Http\Requests\JurusanRequest;
use Modules\Master\Models\Jurusan;
use RealRashid\SweetAlert\Facades\Alert;

class JurusanController extends Controller
{
  public function index()
  {
    Fungsi::hakAksesRead('/master/jurusan');
    $alert = 'Delete Data!';
    $text = "Are you sure you want to delete?";
    confirmDelete($alert, $text);

    $data = Jurusan::latest()->get();
    $title = 'Data Tahun Ajaran';
    return view(
      'master::jurusan/index',
      [
        'title' => $title,
        'data' => $data,
      ]
    );
  }
  public function create()
  {
    Fungsi::hakAksesCreateEdit('/master/jurusan');

    $title = "Tambah Jurusan";
    return view(
      'master::jurusan/form',
      [
        'title' => $title,
      ]
    );
  }
  public function edit($uuid)
  {
    Fungsi::hakAksesCreateEdit('/master/jurusan');
    $title = "Update Data Jurusan";
    $data = Jurusan::where('uuid', $uuid)->firstOrFail();


    return view(
      'master::jurusan/form',
      [
        'title' => $title,
        'data' => $data,
      ]
    );
  }
  public function store(JurusanRequest $request)
  {
    Fungsi::hakAksesStore('/master/jurusan');
    $data = $request->validated();

    if ($request->hasFile('img')) {
      $extension = $request->img->getClientOriginalExtension();
      $newFileName = 'nama_gambar_' . now()->format('YmdHis') . '.' . $extension;
      $request->file('img')->move(public_path('img'), $newFileName);
      $data['img'] = $newFileName;
    }
    if ($request->id) {
      $dataModel = Jurusan::findOrFail($request->id);
      $data['updated_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Update', $dataModel, $data);
    } else {
      $data['created_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Tambah', new Jurusan, $data);
    }
    Alert::success('Success', 'Data berhasil ' . (!empty($request->id) ? 'diupdate' : 'disimpan'));
    return redirect()->route('jurusan.index');
  }
  public function destroy($id)
  {
    Fungsi::hakAksesDelete('/master/jurusan');
    $data = Jurusan::findOrFail($id);
    $data->deleted_by = Auth::user()->username;
    $data->save();
    $data->delete();
    Fungsi::logModelActivity('Hapus', $data);

    Alert::success('Success', 'Data berhasil dihapus!!');
    return redirect()->route('jurusan.index');
  }
}
