<?php

namespace App\Models\DocumentArchive;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

use App\Models\DocumentArchive\Audit\External\EmployeeModel;
use App\Models\DocumentArchive\Document;
use App\Models\DocumentArchive\Location;

class DocumentLocationLog extends Model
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
  protected $table = 'document_location_logs';
  
  /**
   * The attributes that are mass assignable.
   *
   * @var array<int, string>
   */
  protected $fillable = [
  ];

  /**
   * The Employee model.
   *
   * @var string
   */
  protected static $employeeModel = EmployeeModel::class;

  /**
   * The Document model.
   *
   * @var string
   */
  protected static $documentModel = Document::class;

  /**
   * The Location model.
   *
   * @var string
   */
  protected static $locationModel = Location::class;

  /**
   * Returns the creator relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
   */
  public function creator(): BelongsTo
  {
    return $this->BelongsTo(static::$employeeModel, 'encoder', 'EMPID');
  }

  /**
   * Returns the document relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
   */
  public function document(): BelongsTo
  {
    return $this->BelongsTo(static::$documentModel, 'document_id');
  }

  /**
   * Returns the location relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
   */
  public function location(): BelongsTo
  {
    return $this->BelongsTo(static::$locationModel, 'location_id');
  }
}
