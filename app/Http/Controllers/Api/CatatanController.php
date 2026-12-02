<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Catatan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CatatanController extends Controller
{
    public const KATEGORI = ['Kuliah', 'Tugas', 'Pribadi', 'Lainnya'];

    // GET /api/catatan -> 200 OK
    public function index(): JsonResponse
    {
        $rows = Catatan::query()
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'message' => 'Daftar catatan berhasil diambil',
            'data' => $rows->map(fn (Catatan $c) => $this->data($c)),
        ], 200);
    }

    // POST /api/catatan -> 201 Created
    public function store(Request $request): JsonResponse
    {
        $catatan = Catatan::create($this->validated($request));

        return response()->json([
            'message' => 'Catatan berhasil ditambahkan',
            'data' => $this->data($catatan->refresh()),
        ], 201);
    }

    // GET /api/catatan/{id} -> 200 OK / 404 Not Found
    public function show(Catatan $catatan): JsonResponse
    {
        return response()->json([
            'message' => 'Detail catatan berhasil diambil',
            'data' => $this->data($catatan),
        ], 200);
    }

    // PUT /api/catatan/{id} -> 200 OK / 404 / 422
    public function update(Request $request, Catatan $catatan): JsonResponse
    {
        $catatan->update($this->validated($request));

        return response()->json([
            'message' => 'Catatan berhasil diperbarui',
            'data' => $this->data($catatan->refresh()),
        ], 200);
    }

    // DELETE /api/catatan/{id} -> 204 No Content
    public function destroy(Catatan $catatan): Response
    {
        $catatan->delete();

        return response()->noContent();
    }

    // Validasi input: seluruh field wajib diisi -> 422 jika gagal
    private function validated(Request $request): array
    {
        return $request->validate([
            'judul' => 'required|string|max:150',
            'isi' => 'required|string',
            'tanggal' => 'required|date_format:Y-m-d',
            'kategori' => 'required|in:' . implode(',', self::KATEGORI),
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'date_format' => ':attribute harus berformat YYYY-MM-DD.',
            'in' => ':attribute harus salah satu dari: ' . implode(', ', self::KATEGORI) . '.',
        ]);
    }

    private function data(Catatan $c): array
    {
        return [
            'id' => $c->id,
            'judul' => $c->judul,
            'isi' => $c->isi,
            'tanggal' => $c->tanggal?->format('Y-m-d'),
            'kategori' => $c->kategori,
            'created_at' => $c->created_at?->toIso8601String(),
            'updated_at' => $c->updated_at?->toIso8601String(),
        ];
    }
}
