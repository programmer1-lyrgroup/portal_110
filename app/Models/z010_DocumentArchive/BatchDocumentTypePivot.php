<?php

namespace App\Models\z010_DocumentArchive;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class BatchDocumentTypePivot extends Pivot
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
  protected $table = 'batch_document_type';
}
