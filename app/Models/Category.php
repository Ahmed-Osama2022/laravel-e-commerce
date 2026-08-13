<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Str;

class Category extends Model
{
  /** @use HasFactory<\Database\Factories\CategoryFactory> */
  use HasFactory;

  protected $fillable = [
    'vendor_id',
    'name',
    'slug',
  ];


  /**
   * |------------------------- Slug ----------------------------|
   */

  public function slug(): Attribute
  {
    return Attribute::make(
      get: fn($value) => $value,
      set: fn($value) => Str::slug($value),
    );
  }


  public function getRouteKeyName()
  {
    return 'slug';
  }


  /**
   * |----------- Relationships --------------|
   */

  public function vendor(): BelongsTo
  {
    return $this->belongsTo(Vendor::class);
  }

  public function products(): HasMany
  {
    return $this->hasMany(Product::class);
  }

  public function images(): MorphMany
  {
    return $this->morphMany(Image::class, 'imageable');
  }
}
