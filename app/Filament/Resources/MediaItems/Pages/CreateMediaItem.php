<?php

namespace App\Filament\Resources\MediaItems\Pages;

use App\Filament\Resources\MediaItems\MediaItemResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Storage;

class CreateMediaItem extends CreateRecord
{
    protected static string $resource = MediaItemResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['disk'] = config('site.upload_disk');
        $data['title'] ??= pathinfo($data['path'], PATHINFO_FILENAME);
        $data['size_kb'] = (int) ceil(Storage::disk($data['disk'])->size($data['path']) / 1024);

        return $data;
    }
}
