<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guru;

class GuruController extends Controller
{

    public function index()
    {
        $gurus = Guru::all();
        return response()->json($gurus->map(function ($guru) {
            return $this->formatGuru($guru);
        }));
    }

    /**
     * API create wrapper (POST /guru/create)
     */
    public function create(Request $request)
    {
        return $this->store($request);
    }

    /**
     * API read wrapper (GET /guru/read)
     */
    public function read(Request $request)
    {
        if ($request->has('id')) {
            $guru = Guru::find($request->query('id'));
            if (! $guru) return response()->json(['message' => 'Not found'], 404);
            return response()->json($this->formatGuru($guru));
        }

        return $this->index();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string',
            'nip' => 'required|string|unique:gurus,nip',
            'mata_pelajaran' => 'required|string',
        ]);

        $guru = new Guru();
        $guru->nama = $data['nama'];
        $guru->nip = $data['nip'];
        // model fillable differs; assign attribute directly
        $guru->mata_pelajaran = $data['mata_pelajaran'];
        $guru->save();

        return response()->json($this->formatGuru($guru), 201);
    }

    public function show(Guru $guru)
    {
        return response()->json($guru);
    }

    /**
     * API update wrapper (PUT /guru/update) - expects `id` in payload
     */
    public function update(Request $request)
    {
        $id = $request->input('id') ?? $request->query('id') ?? $request->route('id') ?? ($request->isJson() ? $request->json('id') : null);
        if (! $id) return response()->json(['message' => 'id required'], 400);

        $guru = Guru::find($id);
        if (! $guru) return response()->json(['message' => 'Not found'], 404);

        $data = $request->validate([
            'nama' => 'sometimes|required|string',
            'nip' => 'sometimes|required|string|unique:gurus,nip,' . $guru->id,
            'mata_pelajaran' => 'sometimes|required|string',
        ]);

        if (isset($data['nama'])) $guru->nama = $data['nama'];
        if (isset($data['nip'])) $guru->nip = $data['nip'];
        if (isset($data['mata_pelajaran'])) $guru->mata_pelajaran = $data['mata_pelajaran'];
        $guru->save();

        return response()->json($this->formatGuru($guru));
    }

    /**
     * API delete wrapper (DELETE /guru/delete) - expects `id` in payload or query
     */
    public function delete(Request $request)
    {
        $id = $request->input('id') ?? $request->query('id') ?? $request->route('id') ?? ($request->isJson() ? $request->json('id') : null);
        if (! $id) return response()->json(['message' => 'id required'], 400);

        $guru = Guru::find($id);
        if (! $guru) return response()->json(['message' => 'Not found'], 404);

        $guru->delete();
        return response()->json(['message' => 'Data Guru Berhasil Dihapus']);
    }
    private function formatGuru(Guru $guru)
    {
        return [
            'id' => $guru->id,
            'nama' => $guru->nama,
            'nip' => $guru->nip,
            'mata_pelajaran' => $guru->mata_pelajaran,
        ];
    }
}
