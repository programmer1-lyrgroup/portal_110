<?php

namespace App\Models\DocumentArchive\Audit;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use App\Models\DocumentArchive\Audit\External\EmployeeModel;

use App\Models\DocumentArchive\Audit\GroupModel;

class DocumentModel extends Model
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
  protected $table = 'documents';

  /**
   * The primary associated with the model.
   *
   * @var string
   */
  protected $primaryKey = 'document_id';

  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = [
    'reference_name',
    'reference_number'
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
   * Returns the group relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
   */
  public function group(): BelongsTo
  {
    return $this->BelongsTo(static::$groupModel, 'group_id', 'group_id');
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
}
