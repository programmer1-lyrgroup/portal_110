<?php

namespace App\Models\DocumentArchive;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use App\Models\DocumentArchive\Document;
use App\Models\DocumentArchive\LocationLog;

use App\Models\DocumentArchive\Audit\GroupModel;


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
   * The Document model.
   *
   * @var string
   */
  protected static $documentModel = GroupModel::class;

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
  public function documents(): HasMany
  {
    return $this->HasMany(static::$documentModel, 'location_id');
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

  public function setNameAttribute($value='')
  {
    $this->attributes['name'] = strtoupper(trim($value));
  }

}
