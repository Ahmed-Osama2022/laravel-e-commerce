<?php

namespace App\Models;

use App\Enums\VendorStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Vendor extends Model
{
  /** @use HasFactory<\Database\Factories\VendorFactory> */
  use HasFactory;

  protected $fillable = [
    'user_id',
    'store_name',
    'store_slug',
    'phone',
    'address',
    'status',
  ];

  /**
   * |----------------- Casts ----------------|
   */

  protected function casts(): array
  {
    return [
      'status' => VendorStatus::class,
    ];
  }

  /**
   * |----------- Relationships --------------|
   */

  public function user(): BelongsTo
  {
    return $this->belongsTo(User::class);
  }

  public function categories(): HasMany
  {
    return $this->hasMany(Category::class);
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
