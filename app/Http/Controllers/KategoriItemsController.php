<?php

namespace App\Http\Controllers;

use App\Models\KategoriItem;
use App\Models\MasterItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class KategoriItemsController extends Controller
{
    public function index(Request $request)
    {
        $query = KategoriItem::withCount('items');
        if (!empty($request->kode)) $query->where('kode', $request->kode);
        if (!empty($request->nama)) $query->where('nama', 'LIKE', '%' . $request->nama . '%');
        $data['data'] = $query->orderBy('id')->get();
        return view('kategori_items.index.index', $data);
    }

    public function formView($method, $id = 0)
    {
        $data['item'] = $method == 'new' ? [] : KategoriItem::with('items:id')->find($id);
        $data['method'] = $method;
        $data['master_items'] = MasterItem::orderBy('nama')->get(['id', 'kode', 'nama']);
        return view('kategori_items.form.index', $data);
    }

    public function singleView($kode)
    {
        $data['data'] = KategoriItem::with('items')->where('kode', $kode)->firstOrFail();
        return view('kategori_items.single.index', $data);
    }

    public function downloadPdf($kode)
    {
        $data['data'] = KategoriItem::with('items')->where('kode', $kode)->firstOrFail();
        $data['printed_at'] = now()->format('d-m-Y H:i:s');
        return Pdf::loadView('kategori_items.single.pdf', $data)->download('kategori-' . $kode . '.pdf');
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        $kategori = $method == 'new' ? new KategoriItem : KategoriItem::findOrFail($id);

        $request->validate([
            'kode' => 'required|string|max:255|unique:kategori_items,kode,' . ($kategori->id ?? 'NULL'),
            'nama' => 'required|string|max:255',
            'items' => 'nullable|array',
            'items.*' => 'exists:master_items,id',
        ]);

        $kategori->kode = $request->kode;
        $kategori->nama = $request->nama;
        $kategori->save();
        $kategori->items()->sync($request->items ?? []);

        return redirect('kategori-items');
    }

    public function delete($id)
    {
        KategoriItem::findOrFail($id)->delete(); // pivot rows removed by FK cascade
        return redirect('kategori-items');
    }
}
