<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;


class DisposalArticle extends Model
{
    public function getPrimaryImagePathAttribute()
    {
        if (!empty($this->image)) {
            return $this->image;
        }

        $galleryImages = $this->gallery_images;
        if (!empty($galleryImages)) {
            return $galleryImages[0];
        }

        return 'no_image_available.jpg';
    }

    public function getPrimaryImageUrlAttribute()
    {
        $fallbackUrl = asset('public/imgs/default-image.jpg');

        $path = $this->primary_image_path;
        if (empty($path) || $path === 'no_image_available.jpg') {
            return $fallbackUrl;
        }

        if (Storage::disk('public')->exists($path)) {
            return asset('storage/app/public/' . $path);
        }

        return $fallbackUrl;
    }

    public function getGalleryImagesAttribute()
    {
        if (empty($this->images)) {
            return [];
        }

        $decoded = json_decode($this->images, true);

        if (!is_array($decoded)) {
            return [];
        }

        return array_values(array_filter($decoded, function ($imagePath) {
            return !empty($imagePath);
        }));
    }

    public function lot()
    {
        return $this->belongsTo(DisposalLot::class,'disposal_lots_id');
    }

    public function encherissements()
    {
        return $this->hasMany(Encherissement::class,'disposal_articles_id');
    }
}
