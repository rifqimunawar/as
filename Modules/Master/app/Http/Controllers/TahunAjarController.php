<?php

namespace Modules\Master\Http\Controllers;

use App\Helpers\Fungsi;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Master\Http\Requests\TahunAjarRequest;
use Modules\Master\Models\TahunAjar;
use RealRashid\SweetAlert\Facades\Alert;

class TahunAjarController extends Controller
{
  public function index()
  {
    Fungsi::hakAksesRead('/master/tahun_ajar');
    $alert = 'Delete Data!';
    $text = "Are you sure you want to delete?";
    confirmDelete($alert, $text);

    $data = TahunAjar::latest()->get();
    $title = 'Data Tahun Ajaran';
    return view(
      'master::tahun_ajar/index',
      [
        'title' => $title,
        'data' => $data,
      ]
    );
  }
  public function create()
  {
    Fungsi::hakAksesCreateEdit('/master/tahun_ajar');

    $title = "Tambah Tahun Ajaran";
    return view(
      'master::tahun_ajar/form',
      [
        'title' => $title,
      ]
    );
  }
  public function edit($uuid)
  {
    Fungsi::hakAksesCreateEdit('/master/tahun_ajar');
    $title = "Update Data Tahun Ajaran";
    $data = TahunAjar::where('uuid', $uuid)->firstOrFail();


    return view(
      'master::tahun_ajar/form',
      [
        'title' => $title,
        'data' => $data,
      ]
    );
  }
  public function store(TahunAjarRequest $request)
  {
    Fungsi::hakAksesStore('/master/tahun_ajar');
    $data = $request->validated();

    if ($request->hasFile('img')) {
      $extension = $request->img->getClientOriginalExtension();
      $newFileName = 'nama_gambar_' . now()->format('YmdHis') . '.' . $extension;
      $request->file('img')->move(public_path('img'), $newFileName);
      $data['img'] = $newFileName;
    }
    if ($request->id) {
      $dataModel = TahunAjar::findOrFail($request->id);
      $data['updated_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Update', $dataModel, $data);
    } else {
      $data['created_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Tambah', new TahunAjar, $data);
    }
    Alert::success('Success', 'Data berhasil ' . (!empty($request->id) ? 'diupdate' : 'disimpan'));
    return redirect()->route('tahun_ajar.index');
  }
  public function destroy($id)
  {
    Fungsi::hakAksesDelete('/master/tahun_ajar');
    $data = TahunAjar::findOrFail($id);
    $data->deleted_by = Auth::user()->username;
    $data->save();
    $data->delete();
    Fungsi::logModelActivity('Hapus', $data);

    Alert::success('Success', 'Data berhasil dihapus!!');
    return redirect()->route('tahun_ajar.index');
  }
}
