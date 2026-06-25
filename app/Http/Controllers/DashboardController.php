<?php

namespace App\Http\Controllers;

use App\Services\PerkiraanBiayaService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private PerkiraanBiayaService $service) {}

    public function index(Request $request)
    {
        $search  = (string) $request->get('search', '');
        $bangsal = (string) $request->get('bangsal', '');
        $status  = (string) $request->get('status', '');

        $result   = $this->service->getPasienAktif($search, $bangsal, $status);
        $data     = $result['data'];
        $totals   = $result['totals'];
        $summary  = $this->service->getSummary($data);
        $bangsals = $this->service->getBangsalList();

        return view('dashboard.index', compact('data', 'totals', 'summary', 'bangsals', 'search', 'bangsal', 'status'));
    }

    /**
     * Endpoint JSON untuk auto-refresh AJAX.
     */
    public function jsonData(Request $request)
    {
        $search  = (string) $request->get('search', '');
        $bangsal = (string) $request->get('bangsal', '');
        $status  = (string) $request->get('status', '');

        $result  = $this->service->getPasienAktif($search, $bangsal, $status);
        $summary = $this->service->getSummary($result['data']);

        return response()->json([
            'data'    => $result['data'],
            'totals'  => $result['totals'],
            'summary' => $summary,
        ]);
    }
}
