<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class Car extends Model
{
    protected $fillable = [
        'model',
        'type',
        'engine',
        'transmission',
        'reg_number',
        'daily_price',
        'status',
    ];

    public function getCarTitle(): string
    {
      return ucfirst($this->model). " ($this->type)";
    }

    public function getCartStats(): string
    {
      return "$this->transmission/$this->engine";
    }

    public function getImageUrlAttribute()
    {
        return $this->image_path
            ? asset($this->image_path)
            : '<i class="far fa-image"></i>';
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function storeImage(Request $request): self
    {
        $request->validate([
            'image' => 'required|image|max:5120',
        ]);

        $path = $request->file('image')->store('uploads', 'public');

        $this->image_path = $path;
        $this->save();

        return $this;
    }

    public function removeImage(): self
    {
        if ($this->image_path && Storage::disk('public')->exists($this->image_path))
            Storage::disk('public')->delete($this->image_path);

        $this->image_path = null;
        $this->save();

        return $this;
    }
}
