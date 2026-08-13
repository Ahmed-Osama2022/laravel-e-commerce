<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Str;

class Product extends Model
{
  /** @use HasFactory<\Database\Factories\ProductFactory> */
  use HasFactory;

  protected $fillable = [
    'category_id',
    'vendor_id',
    'name',
    'slug',
    'price',
    'description',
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

  public function category(): BelongsTo
  {
    return $this->belongsTo(Category::class);
  }

  public function vendor(): BelongsTo
  {
    return $this->belongsTo(Vendor::class);
  }

  public function images(): MorphMany
  {
    return $this->morphMany(Image::class, 'imageable');
  }
}
