<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'total' => Visit::count(),
            'today' => Visit::whereDate('visited_at', today())->count(),
            'students' => Visit::where('visitor_type', 'mahasiswa')->count(),
            'guests' => Visit::where('visitor_type', 'tamu')->count(),
            'latest' => Visit::latest('visited_at')->take(8)->get(),
        ]);
    }

    public function visits(Request $request)
    {
        $query = Visit::query();
        if ($request->filled('q')) {
            $term = $request->q;
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('nrp', 'like', "%{$term}%")
                  ->orWhere('origin', 'like', "%{$term}%")
                  ->orWhere('purpose', 'like', "%{$term}%");
            });
        }
        if ($request->filled('type') && in_array($request->type, ['mahasiswa', 'tamu'], true)) {
            $query->where('visitor_type', $request->type);
        }
        if ($request->filled('date')) $query->whereDate('visited_at', $request->date);

        return view('admin.visits', ['visits' => $query->latest('visited_at')->paginate(15)->withQueryString()]);
    }

    public function show(Visit $visit) { return view('admin.detail', compact('visit')); }

    public function printDetail(Visit $visit)
    {
        return view('admin.print-detail', compact('visit'));
    }

    public function destroy(Visit $visit)
    {
        $visit->delete();
        return redirect()->route('admin.visits')->with('success', 'Data kunjungan berhasil dihapus.');
    }

    public function print(Request $request)
    {
        $visits = Visit::query()
            ->when($request->filled('date'), fn($q) => $q->whereDate('visited_at', $request->date))
            ->when($request->filled('type') && in_array($request->type, ['mahasiswa','tamu'], true), fn($q) => $q->where('visitor_type', $request->type))
            ->latest('visited_at')->get();
        return view('admin.print', compact('visits'));
    }
}
