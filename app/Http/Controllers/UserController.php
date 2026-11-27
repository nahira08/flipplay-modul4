<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Media;
use App\Http\Requests\AddCollectionRequest;
use App\Http\Resources\UserResource;

class UserController extends Controller
{
    // Menampilkan seluruh pengguna
    public function index()
    {
        $users = User::with('media')->paginate(10);

        return UserResource::collection($users);
    }

    // Menampilkan koleksi pengguna
    public function collection(User $user)
    {
        return new UserResource(
            $user->load('media')
        );
    }

    // Menambahkan media ke koleksi pengguna
    public function addCollection(
        AddCollectionRequest $request,
        User $user
    ) {
        $mediaId = $request->validated()['media_id'];

        $result = $user->media()
            ->syncWithoutDetaching([$mediaId]);

        if (empty($result['attached'])) {
            return response()->json([
                'message' => 'Media sudah ada di koleksi pengguna',
            ], 409);
        }

        return response()->json([
            'message' => 'Media berhasil ditambahkan ke koleksi',
        ], 201);
    }

    // Menghapus media dari koleksi pengguna
    public function removeCollection(
        User $user,
        Media $media
    ) {
        $deleted = $user->media()
            ->detach($media->id);

        if (!$deleted) {
            return response()->json([
                'message' => 'Media tidak ditemukan dalam koleksi pengguna',
            ], 404);
        }

        return response()->json([
            'message' => 'Media berhasil dihapus dari koleksi',
        ]);
    }
}