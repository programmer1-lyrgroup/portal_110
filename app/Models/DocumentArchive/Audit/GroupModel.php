<?php

namespace App\Models\DocumentArchive\Audit;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use App\Models\BusinessUnit\Branch;

use App\Models\DocumentArchive\Audit\External\EmployeeModel;

use App\Models\DocumentArchive\Audit\DocumentModel;
use App\Models\DocumentArchive\Audit\GroupCommentModel;
use App\Models\DocumentArchive\Audit\LibraryModel;
use App\Models\DocumentArchive\Audit\TransactionModel;

use App\Models\DocumentArchive\Location;

class GroupModel extends Model
{
  use HasFactory;

  /**
   * The Database associated with the model.
   *
   * @var string
   */
  protected $connection = 'document_archive_audit';

  /**
   * The table associated with the model.
   *
   * @var string
   */
  protected $table = 'groups';

  /**
   * The primary associated with the model.
   *
   * @var string
   */
  protected $primaryKey = 'group_id';

  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = [
    'month_year',
    'status'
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
   * The Branch model.
   *
   * @var string
   */
  protected static $branchModel = Branch::class;

  /**
   * The Document model.
   *
   * @var string
   */
  protected static $documentModel = DocumentModel::class;

  /**
   * The Employee model.
   *
   * @var string
   */
  protected static $employeeModel = EmployeeModel::class;
  
  /**
   * The Comment model.
   *
   * @var string
   */
  protected static $commentModel = GroupCommentModel::class;

  /**
   * The Data Library model.
   *
   * @var string
   */
  protected static $libraryModel = LibraryModel::class;

  /**
   * The Data Location model.
   *
   * @var string
   */
  protected static $locationModel = Location::class;

  /**
   * The Transaction model.
   *
   * @var string
   */
  protected static $transactionModel = TransactionModel::class;

  /**
   * Returns the comment relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\HasOne
   */
  public function comment(): HasOne
  {
    return $this->HasOne(static::$commentModel, 'group_id');
  }

  /**
   * Returns the document contents relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\HasMany
   */
  public function documents(): HasMany
  {
    return $this->HasMany(static::$documentModel, 'group_id');
  }

  /**
   * Returns the branch relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
   */
  public function branch(): BelongsTo
  {
    return $this->BelongsTo(static::$branchModel, 'branch_code', 'new_bchdept_code');
  }

  /**
   * Returns the document type relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
   */
  public function document_type(): BelongsTo
  {
    return $this->BelongsTo(static::$libraryModel, 'document_type_libcode', 'LibCode');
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
   * Returns the employee updater relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
   */
  public function responsible(): BelongsTo
  {
    return $this->BelongsTo(static::$employeeModel, 'updatedby', 'EMPID');
  }

  /**
   * Returns the transactions relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
   */
  public function transactions(): BelongsToMany
  {
    return $this->belongsToMany(static::$transactionModel, 'group_transaction', 'group_id', 'transaction_id')
                // ->withTimestamps()
                ->using('App\Models\DocumentArchive\Audit\GroupTransactionModel')
                ->orderBy('group_transaction.created_at','desc');
  }

  public function setNameAttribute($value = false)
  {
    $this->attributes['name'] = ($value) ? $value : Str::uuid()->toString();
  }
}

