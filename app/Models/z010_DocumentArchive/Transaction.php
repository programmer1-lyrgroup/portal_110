<?php

namespace App\Models\z010_DocumentArchive;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

use App\Models\z010_DocumentArchive\Batch;

use App\Models\Employee;

class Transaction extends Model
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
  protected $table = 'transactions';

  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = [
    'reference_number',
    'reference_date',
    'code',
    'type',
    'received_by',
    'submitted_by',
    'remarks',
    'location'
  ];

  /**
   * {@inheritDoc}
   */
  protected $dates = [
    'reference_date'
  ];

  /**
   * The Batch model.
   *
   * @var string
   */
  protected static $batchModel = Batch::class;

  /**
   * The Employee model.
   *
   * @var string
   */
  protected static $employeeModel = Employee::class;

  /**
   * Returns the creator relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
   */
  public function created_by(): BelongsTo
  {
    return $this->BelongsTo(static::$employeeModel, 'created_by_id', 'EMPID');
  }

  /**
   * Returns the editor relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
   */
  public function updated_by(): BelongsTo
  {
    return $this->BelongsTo(static::$employeeModel, 'updated_by_id', 'EMPID');
  }

  /**
   * Returns the updater relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
   */
  public function batch(): BelongsTo
  {
    return $this->BelongsTo(static::$batchModel, 'batch_id');
  }
  
}
