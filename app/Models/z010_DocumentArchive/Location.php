<?php

namespace App\Models\z010_DocumentArchive;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;

use App\Models\z010_DocumentArchive\Batch;

class Location extends Model
{
  use HasFactory;

  /**
   * The Database associated with the model.
   *
   * @var string
   */
  protected $connection = 'z010_document_archives';

  /**
   * The table associated with the model.
   *
   * @var string
   */
  protected $table = 'locations';
  
  /**
   * The attributes that are mass assignable.
   *
   * @var array<int, string>
   */
  protected $fillable = [
    'name',
    'active'
  ];

  /**
   * The Batch model.
   *
   * @var string
   */
  protected static $batchModel = Batch::class;

  /**
   * Returns the locations relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
   */
  public function batches(): BelongsToMany
  {
    return $this->belongsToMany(static::$batchModel, 'batch_location', 'location_id', 'batch_id')
                ->withTimestamps()
                ->using('App\Models\z010_DocumentArchive\BatchLocationPivot');
  }

  public function setNameAttribute($value='')
  {
    $this->attributes['name'] = strtoupper(trim($value));
  }
}
