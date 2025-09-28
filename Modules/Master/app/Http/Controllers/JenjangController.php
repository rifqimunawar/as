<?php

namespace Modules\Master\Http\Controllers;

use App\Helpers\Fungsi;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Master\Http\Requests\JenjangRequest;
use Modules\Master\Models\Jenjang;
use RealRashid\SweetAlert\Facades\Alert;

class JenjangController extends Controller
{
  public function index()
  {
    Fungsi::hakAksesRead('/master/jenjang');
    $alert = 'Delete Data!';
    $text = "Are you sure you want to delete?";
    confirmDelete($alert, $text);

    $data = Jenjang::latest()->get();
    $title = 'Data Jenjang';
    return view(
      'master::jenjang/index',
      [
        'title' => $title,
        'data' => $data,
      ]
    );
  }
  public function create()
  {
    Fungsi::hakAksesCreateEdit('/master/jenjang');

    $title = "Tambah Jenjang";
    return view(
      'master::jenjang/form',
      [
        'title' => $title,
      ]
    );
  }
  public function edit($uuid)
  {
    Fungsi::hakAksesCreateEdit('/master/jenjang');
    $title = "Update Data Jenjang";
    $data = Jenjang::where('uuid', $uuid)->firstOrFail();


    return view(
      'master::jenjang/form',
      [
        'title' => $title,
        'data' => $data,
      ]
    );
  }
  public function store(JenjangRequest $request)
  {
    Fungsi::hakAksesStore('/master/jenjang');
    $data = $request->validated();

    if ($request->hasFile('img')) {
      $extension = $request->img->getClientOriginalExtension();
      $newFileName = 'nama_gambar_' . now()->format('YmdHis') . '.' . $extension;
      $request->file('img')->move(public_path('img'), $newFileName);
      $data['img'] = $newFileName;
    }
    if ($request->id) {
      $dataModel = Jenjang::findOrFail($request->id);
      $data['updated_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Update', $dataModel, $data);
    } else {
      $data['created_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Tambah', new Jenjang, $data);
    }
    Alert::success('Success', 'Data berhasil ' . (!empty($request->id) ? 'diupdate' : 'disimpan'));
    return redirect()->route('jenjang.index');
  }
  public function destroy($id)
  {
    Fungsi::hakAksesDelete('/master/jenjang');
    $data = Jenjang::findOrFail($id);
    $data->deleted_by = Auth::user()->username;
    $data->save();
    $data->delete();
    Fungsi::logModelActivity('Hapus', $data);

    Alert::success('Success', 'Data berhasil dihapus!!');
    return redirect()->route('jenjang.index');
  }
}
