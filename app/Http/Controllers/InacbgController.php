<?php

namespace App\Http\Controllers;

use App\Services\PerkiraanBiayaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InacbgController extends Controller
{
    public function __construct(private PerkiraanBiayaService $service) {}

    public function index(Request $request)
    {
        $search = (string) $request->get('search', '');
        $items  = $this->service->getInacbgDummy($search);

        return view('inacbg.index', compact('items', 'search'));
    }

    public function update(Request $request, string $kdPenyakit)
    {
        $request->validate(['biaya' => 'required|numeric|min:0']);

        DB::table('inacbg_dummy')->updateOrInsert(
            ['kd_penyakit' => $kdPenyakit],
            ['biaya'       => $request->biaya]
        );

        return response()->json(['success' => true, 'biaya' => $request->biaya]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'kd_penyakit' => 'required|string|max:10',
            'biaya'       => 'required|numeric|min:0',
        ]);

        DB::table('inacbg_dummy')->updateOrInsert(
            ['kd_penyakit' => strtoupper(trim($request->kd_penyakit))],
            ['biaya'       => $request->biaya]
        );

        return redirect()->route('inacbg.index')->with('success', "Tarif {$request->kd_penyakit} berhasil disimpan.");
    }

    public function destroy(string $kdPenyakit)
    {
        DB::table('inacbg_dummy')->where('kd_penyakit', $kdPenyakit)->delete();
        return response()->json(['success' => true]);
    }
}
