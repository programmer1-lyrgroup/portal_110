<?php

namespace App\Models\DocumentArchive\Legal;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

use App\Models\DocumentArchive\Legal\DocumentModel;
use App\Models\DocumentArchive\Legal\GroupBuyerModel;
use App\Models\DocumentArchive\Legal\TransactionModel;


class GroupModel extends Model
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
    'name',
    'seller',
    'location',
    'actual_paid',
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
   * The Document model.
   *
   * @var string
   */
  protected static $buyerModel = GroupBuyerModel::class;

  /**
   * The Document model.
   *
   * @var string
   */
  protected static $documentModel = DocumentModel::class;

  /**
   * The Transaction model.
   *
   * @var string
   */
  protected static $transactionModel = TransactionModel::class;

  /**
   * Returns the document contents relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\HasMany
   */
  public function buyers(): HasMany
  {
    return $this->HasMany(static::$buyerModel, 'group_id');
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
}
