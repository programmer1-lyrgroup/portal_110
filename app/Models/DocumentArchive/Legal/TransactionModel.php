<?php

namespace App\Models\DocumentArchive\Legal;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;

use App\Models\DocumentArchive\Legal\GroupModel;
use App\Models\DocumentArchive\Legal\External\EmployeeModel;

class TransactionModel extends Model
{
  use HasFactory;

  /**
   * The Database associated with the model.
   *
   * @var string
   */
  protected $connection = 'document_archive_legal';

  /**
   * The table associated with the model.
   *
   * @var string
   */
  protected $table = 'transactions';

  /**
   * The primary associated with the model.
   *
   * @var string
   */
  protected $primaryKey = 'transaction_id';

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
    'purpose',
    'remarks'
  ];

  /**
   * The name of the "created at" column.
   *
   * @var string
   */
  const CREATED_AT = 'datecreated';

  /**
   * The name of the "updated at" column.
   *
   * @var string
   */
  const UPDATED_AT = 'lastupdate';

  /**
   * The Employee model.
   *
   * @var string
   */
  protected static $employeeModel = EmployeeModel::class;

  /**
   * The Group model.
   *
   * @var string
   */
  protected static $groupModel = GroupModel::class;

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
   * Returns the updater relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
   */
  public function responsible(): BelongsTo
  {
    return $this->BelongsTo(static::$employeeModel, 'updatedby', 'EMPID');
  }

  /**
   * Returns the groups relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
   */
  public function groups(): BelongsToMany
  {
    return $this->belongsToMany(static::$groupModel, 'group_transaction', 'transaction_id', 'group_id')
                // ->withTimestamps()
                ->using('App\Models\DocumentArchive\Legal\GroupTransactionModel')
                ->orderBy('group_transaction.created_at','desc');
  }
}
