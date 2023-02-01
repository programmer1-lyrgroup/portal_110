<?php

namespace App\Models\FileArchive;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

use App\Models\FileArchive\LocationLog;
use App\Models\FileArchive\File;
use App\Models\User;

class Location extends Model
{
  use HasFactory;

  /**
   * The Database associated with the model.
   *
   * @var string
   */
  protected $connection = 'z011_file_archives';

  /**
   * The table associated with the model.
   *
   * @var stringB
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
   * The Employee model.
   *
   * @var string
   */
  protected static $userModel = User::class;

  /**
   * The File model.
   *
   * @var string
   */
  protected static $fileModel = File::class;

  /**
   * The Location Log model.
   *
   * @var string
   */
  protected static $locationLogtModel = LocationLog::class;

  /**
   * Returns the wing_bands relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\HasMany
   */
  public function files(): HasMany
  {
    return $this->HasMany(static::$fileModel, 'location_id');
  }

  /**
   * Returns the Location Logs relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\HasMany
   */
  public function logs(): HasMany
  {
    return $this->HasMany(static::$locationLogtModel, 'location_id');
  }

  public function setNameAttribute($value)
  {
    $this->attributes['name'] = trim($value);
  }

  /**
   * Returns the created by relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
   */
  public function created_by(): BelongsTo
  {
    return $this->BelongsTo(static::$userModel, 'created_by');
  }

  /**
   * Returns the updated by relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
   */
  public function updated_by(): BelongsTo
  {
    return $this->BelongsTo(static::$userModel, 'updated_by');
  }

  public static function getLocation($active = true)
  {
    return Location::withCount('files')
        ->when($active, function ($query) {
            return $query->where('active', true);
        })
        ->orderBy('created_at', 'DESC')
        ->get();
  }
}
