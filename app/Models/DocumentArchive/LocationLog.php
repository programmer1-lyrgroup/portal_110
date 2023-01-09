<?php

namespace App\Models\DocumentArchive;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

use App\Models\DocumentArchive\Audit\External\EmployeeModel;
use App\Models\DocumentArchive\Location;

class LocationLog extends Model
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
  protected $table = 'location_logs';
  
  /**
   * The attributes that are mass assignable.
   *
   * @var array<int, string>
   */
  protected $fillable = [
    'action',
    'responsible'
  ];

  /**
   * The Employee model.
   *
   * @var string
   */
  protected static $employeeModel = EmployeeModel::class;

  /**
   * The Location model.
   *
   * @var string
   */
  protected static $locationModel = Location::class;

  /**
   * Returns the location relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
   */
  public function location(): BelongsTo
  {
    return $this->BelongsTo(static::$locationModel, 'location_id');
  }

  /**
   * Returns the updater relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
   */
  public function responsible(): BelongsTo
  {
    return $this->BelongsTo(static::$employeeModel, 'responsible', 'EMPID');
  }

  public function setActionAttribute($value='')
  {
    $this->attributes['action'] = strtoupper(trim($value));
  }
}
