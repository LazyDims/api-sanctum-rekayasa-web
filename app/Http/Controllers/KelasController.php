<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;

class KelasController extends Controller
{
    public function index()
    {
        $kelases = Kelas::with('siswas')->get();
        return response()->json($kelases->map(function ($kelas) {
            return $this->formatKelas($kelas);
        }));
    }

    /**
     * API create wrapper (POST /kelas/create)
     */
    public function create(Request $request)
    {
        return $this->store($request);
    }

    /**
     * API read wrapper (GET /kelas/read)
     */
    public function read(Request $request)
    {
        if ($request->has('id')) {
            $kelas = Kelas::with(['siswas','wali'])->find($request->query('id'));
            if (! $kelas) return response()->json(['message' => 'Not found'], 404);
            return response()->json($this->formatKelas($kelas));
        }

        return $this->index();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kelas' => 'required|string|max:20',
            'wali_kelas' => 'nullable|integer|exists:gurus,id',
        ]);

        $kelas = Kelas::create($data);
        $kelas->load('wali');
        return response()->json($this->formatKelas($kelas), 201);
    }

    public function show(Kelas $kelas)
    {
        $kelas->load(['siswas','wali']);
        return response()->json($this->formatKelas($kelas));
    }
    /**
     * API update wrapper (PUT /kelas/update) - expects `id` in payload
     */
    public function update(Request $request)
    {
        $id = $request->input('id') ?? $request->query('id') ?? $request->route('id') ?? ($request->isJson() ? $request->json('id') : null);
        if (! $id) return response()->json(['message' => 'id required'], 400);

        $kelas = Kelas::find($id);
        if (! $kelas) return response()->json(['message' => 'Not found'], 404);

        $data = $request->validate([
            'nama_kelas' => 'sometimes|required|string|max:20',
            'wali_kelas' => 'nullable|integer|exists:gurus,id',
        ]);

        $kelas->update($data);
        $kelas->refresh()->load('wali');
        return response()->json($this->formatKelas($kelas));
    }

    /**
     * API delete wrapper (DELETE /kelas/delete) - expects `id` in payload or query
     */
    public function delete(Request $request)
    {
        $id = $request->input('id') ?? $request->query('id') ?? $request->route('id') ?? ($request->isJson() ? $request->json('id') : null);
        if (! $id) return response()->json(['message' => 'id required'], 400);

        $kelas = Kelas::find($id);
        if (! $kelas) return response()->json(['message' => 'Not found'], 404);

        $kelas->delete();
        return response()->json(['message' => 'Data Kelas Berhasil Dihapus']);
    }

    private function formatKelas(Kelas $kelas)
    {
        return [
            'id' => $kelas->id,
            'kelas' => $kelas->nama_kelas,
            'wali_kelas' => optional($kelas->wali)->nama,
        ];
    }
}
