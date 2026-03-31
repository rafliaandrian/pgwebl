<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PolylinesModel;   // ⭐ WAJIB

class PolylinesController extends Controller   // ⭐ Huruf besar
{
    protected $polylines;

    public function __construct()
    {
        $this->polylines = new PolylinesModel();   // ⭐ Huruf besar
    }

    public function index()
    {
        //
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $data = [
            'geom' => $request->geometry_polyline,
            'name' => $request->name,
            'description' => $request->description,
        ];

        $this->polylines->insert($data);

        return redirect('peta');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}
