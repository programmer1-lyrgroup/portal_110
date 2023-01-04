<?php

namespace App\Models\DocumentArchive\Legal;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentModel extends Model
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
    'documents_prepared',
    'bir',
    'actual',
    'copies',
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
}
