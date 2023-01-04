<?php

namespace App\Models\DocumentArchive\Audit;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Relations\Pivot;

class DocumentTransactionModel extends Pivot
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
  protected $table = 'document_transaction';
}
