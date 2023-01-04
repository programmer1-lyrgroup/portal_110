<?php

namespace App\Models\DocumentArchive\Legal;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Relations\Pivot;

class GroupTransactionModel extends Pivot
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
  protected $table = 'group_transaction';
}
