<?php

namespace App\Services\Account\Repository;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ResidentRepository
{
    public function pending()
    {
        return User::where('role', 'resident')->whereNull('verified_at')->whereNotNull('id_path')
            ->orderBy('updated_at')->get(['id', 'name', 'address', 'contact_number']);
    }

    public function find(int $id): User
    {
        return User::where('role', 'resident')->findOrFail($id);
    }

    public function saveId(User $user, UploadedFile $file): void
    {
        $this->removeFile($user);
        $user->id_path = $file->store('ids', 's3');
        $user->save();
    }

    public function approve(int $id): void
    {
        $user = $this->find($id);
        $user->verified_at = now();
        $user->save();
    }

    public function reject(int $id): void
    {
        $user = $this->find($id);
        $this->removeFile($user);
        $user->id_path = null;
        $user->save();
    }

    private function removeFile(User $user): void
    {
        if ($user->id_path) {
            Storage::disk('s3')->delete($user->id_path);
        }
    }
}
