<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Illuminate\Http\Request;
use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;

class MediaController extends Controller
{
    // Menampilkan seluruh media dan pencarian judul
    public function index(Request $request)
    {
        $query = Media::with('users');

        if ($request->filled('search')) {
            $query->where(
                'title',
                'like',
                '%' . $request->search . '%'
            );
        }

        $media = $query->paginate(10);

        return MediaResource::collection($media);
    }

    // Menambahkan media baru
    public function store(StoreMediaRequest $request)
    {
        $media = Media::create(
            $request->validated()
        );

        return (new MediaResource($media))
            ->response()
            ->setStatusCode(201);
    }

    // Menampilkan detail satu media
    public function show(Media $media)
    {
        return new MediaResource(
            $media->load('users')
        );
    }

    // Memperbarui data media
    public function update(
        StoreMediaRequest $request,
        Media $media
    ) {
        $media->update($request->validated());

        return new MediaResource($media);
    }

    // Menghapus media
    public function destroy(Media $media)
    {
        $media->delete();

        return response()->json([
            'message' => 'Media berhasil dihapus',
        ]);
    }
}