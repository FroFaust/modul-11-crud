<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Dpo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class DpoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $drop_points = Dpo::all();
        $kode_branchs = Branch::all(['kode_branch', 'city']);

        return view('admin.drop-point', compact('drop_points', 'kode_branchs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.drop-point');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name_drop_point' => 'required',
            'kode_branch' => 'required|exists:branches,kode_branch',
            'address_drop_point' => 'required',
            'google_maps_drop_point' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        do {
            $kode_drop_point = substr('M' . strtoupper(Str::random(4)), 0, 5);
        } while (Dpo::where('kode_drop_point', $kode_drop_point)->exists());

        Dpo::create([
            'kode_drop_point' => $kode_drop_point,
            'kode_branch' => $request->kode_branch,
            'name_drop_point' => $request->name_drop_point,
            'address_drop_point' => $request->address_drop_point,
            'google_maps_drop_point' => $request->google_maps_drop_point,
        ]);

        return redirect()->route('dpo.index')
            ->with('success', 'Drop Point berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Dpo $dpo)
    {
        $drop_points = Dpo::all();
        $kode_branchs = Branch::all(['kode_branch', 'city']);

        return view('admin.drop-point', compact('drop_points', 'kode_branchs'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($kode_drop_point)
    {
        $dpo = Dpo::findOrFail($kode_drop_point);
        $kode_branchs = Branch::all(['kode_branch', 'city']);

        return view('admin.drop-point-edit', compact('dpo', 'kode_branchs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $kode_drop_point)
    {
        $validator = Validator::make($request->all(), [
            'name_drop_point' => 'required',
            'kode_branch' => 'required|exists:branches,kode_branch',
            'address_drop_point' => 'required',
            'google_maps_drop_point' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $dpo = Dpo::findOrFail($kode_drop_point);

        $dpo->update([
            'kode_branch' => $request->kode_branch,
            'name_drop_point' => $request->name_drop_point,
            'address_drop_point' => $request->address_drop_point,
            'google_maps_drop_point' => $request->google_maps_drop_point,
        ]);

        return redirect()->route('dpo.index')
            ->with('success', 'Drop Point berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($kode_drop_point)
    {
        $dpo = Dpo::findOrFail($kode_drop_point);
        $dpo->delete();

        return redirect()->route('dpo.index')
            ->with('success', 'Data Drop Point berhasil dihapus.');
    }
}

