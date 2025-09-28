<?php

namespace Modules\Master\Http\Controllers;

use App\Helpers\Fungsi;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Master\Http\Requests\RekeningRequest;
use Modules\Master\Models\Rekening;
use RealRashid\SweetAlert\Facades\Alert;

class RekeningController extends Controller
{
  public function index()
  {
    Fungsi::hakAksesRead('/master/rekening');
    $alert = 'Delete Data!';
    $text = "Are you sure you want to delete?";
    confirmDelete($alert, $text);

    $data = Rekening::latest()->get();
    $title = 'Data Tahun Ajaran';
    return view(
      'master::rekening/index',
      [
        'title' => $title,
        'data' => $data,
      ]
    );
  }
  public function create()
  {
    Fungsi::hakAksesCreateEdit('/master/rekening');

    $title = "Tambah Rekening";
    return view(
      'master::rekening/form',
      [
        'title' => $title,
      ]
    );
  }
  public function edit($uuid)
  {
    Fungsi::hakAksesCreateEdit('/master/rekening');
    $title = "Update Data Rekening";
    $data = Rekening::where('uuid', $uuid)->firstOrFail();


    return view(
      'master::rekening/form',
      [
        'title' => $title,
        'data' => $data,
      ]
    );
  }
  public function store(RekeningRequest $request)
  {
    Fungsi::hakAksesStore('/master/rekening');
    $data = $request->validated();

    if ($request->hasFile('img')) {
      $extension = $request->img->getClientOriginalExtension();
      $newFileName = 'nama_gambar_' . now()->format('YmdHis') . '.' . $extension;
      $request->file('img')->move(public_path('img'), $newFileName);
      $data['img'] = $newFileName;
    }
    if ($request->id) {
      $dataModel = Rekening::findOrFail($request->id);
      $data['updated_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Update', $dataModel, $data);
    } else {
      $data['created_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Tambah', new Rekening, $data);
    }
    Alert::success('Success', 'Data berhasil ' . (!empty($request->id) ? 'diupdate' : 'disimpan'));
    return redirect()->route('rekening.index');
  }
  public function destroy($id)
  {
    Fungsi::hakAksesDelete('/master/rekening');
    $data = Rekening::findOrFail($id);
    $data->deleted_by = Auth::user()->username;
    $data->save();
    $data->delete();
    Fungsi::logModelActivity('Hapus', $data);

    Alert::success('Success', 'Data berhasil dihapus!!');
    return redirect()->route('rekening.index');
  }
}
