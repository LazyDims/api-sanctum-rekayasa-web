<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $siswas = Siswa::with('kelas')->get();
        $result = $siswas->map(function($s){
            return $this->formatSiswa($s);
        });

        return response()->json($result);
    }

    /**
     * API create wrapper (POST /siswa/create)
     */
    public function create(Request $request)
    {
        return $this->store($request);
    }

    /**
     * API read wrapper (GET /siswa/read). If `id` query param provided, returns single resource.
     */
    public function read(Request $request)
    {
        if ($request->has('id')) {
            $siswa = Siswa::with('kelas')->find($request->query('id'));
            if (! $siswa) return response()->json(['message' => 'Not found'], 404);
            return response()->json($this->formatSiswa($siswa));
        }

        return $this->index();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'nama' => 'required|string|max:100',
                'nis' => 'required|string|max:20|unique:siswas,nis',
                'kelas_id' => 'required|integer|exists:kelas,id',
                'alamat' => 'nullable|string',
            ]);

            $siswa = Siswa::create($data);
            $siswa->load('kelas');
            return response()->json($this->formatSiswa($siswa), 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error('Siswa store error: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json([
                'error' => $e->getMessage(),
                'type' => get_class($e),
            ], 500);
        }
    }
    /**
     * API update wrapper (PUT /siswa/update) - expects `id` in payload
     */
    public function update(Request $request)
    {
        $id = $request->input('id');
        if (! $id) return response()->json(['message' => 'id required'], 400);

        $siswa = Siswa::find($id);
        if (! $siswa) return response()->json(['message' => 'Not found'], 404);

        $data = $request->validate([
            'nama' => 'sometimes|required|string|max:100',
            'nis' => 'sometimes|required|string|max:20|unique:siswas,nis,' . $siswa->id,
            'kelas_id' => 'sometimes|required|integer|exists:kelas,id',
            'alamat' => 'nullable|string',
        ]);

        $siswa->update($data);
        $siswa->refresh()->load('kelas');
        return response()->json($this->formatSiswa($siswa));
    }

    /**
     * API delete wrapper (DELETE /siswa/delete) - expects `id` in payload or query
     */
    public function delete(Request $request)
    {
        // Accept id from JSON body, form data, query string, or route parameter
        $id = $request->input('id') ?? $request->query('id') ?? $request->route('id') ?? ($request->isJson() ? $request->json('id') : null);

        if (! $id) return response()->json(['message' => 'id required'], 400);

        $siswa = Siswa::find($id);
        if (! $siswa) return response()->json(['message' => 'Not found'], 404);

        $siswa->delete();
        return response()->json(['message' => 'Data Siswa Berhasil Dihapus']);
    }

    /**
     * Format siswa to compact response
     */
    private function formatSiswa(Siswa $siswa)
    {
        return [
            'id' => $siswa->id,
            'nama' => $siswa->nama,
            'nis' => $siswa->nis,
            'kelas' => optional($siswa->kelas)->nama_kelas,
            'alamat' => $siswa->alamat,
        ];
    }
}
