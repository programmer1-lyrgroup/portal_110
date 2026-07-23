<?php

namespace App\Models\z010_DocumentArchive;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

use App\Models\BusinessUnit\Branch;

use App\Models\z010_DocumentArchive\Transaction;
use App\Models\z010_DocumentArchive\DocumentType;
use App\Models\z010_DocumentArchive\Location;

class Batch extends Model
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
  protected $table = 'batches';

  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = [
    'name',
    'document_type',
    'document_date',
    'status',
    'code'
  ];

  /**
   * The Branch model.
   *
   * @var string
   */
  protected static $branchModel = Branch::class;

  /**
   * The DocumentType model.
   *
   * @var string
   */
  protected static $documentTypehModel = DocumentType::class;

  /**
   * The Location model.
   *
   * @var string
   */
  protected static $locationModel = Location::class;

  /**
   * The Transaction model.
   *
   * @var string
   */
  protected static $transactionModel = Transaction::class;

  /**
   * Returns the branch relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
   */
  public function transactions(): HasMany
  {
    return $this->HasMany(static::$transactionModel, 'batch_id');
  }

  /**
   * Returns the branch relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
   */
  public function branch(): BelongsTo
  {
    return $this->BelongsTo(static::$branchModel, 'branch_id', 'id');
  }

  /**
   * Returns the transactions relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
   */
  public function attachments(): BelongsToMany
  {
    return $this->belongsToMany(static::$documentTypehModel, 'batch_document_type', 'batch_id', 'document_type_id')
		->withTimestamps()
                ->using('App\Models\z010_DocumentArchive\BatchDocumentTypePivot')
                ->orderBy('batch_document_type.created_at','desc');
  }

  /**
   * Returns the locations relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
   */
  public function locations(): BelongsToMany
  {
    return $this->belongsToMany(static::$locationModel, 'batch_location', 'batch_id', 'location_id')
                ->withTimestamps()
                ->using('App\Models\z010_DocumentArchive\BatchLocationPivot')
                ->orderBy('batch_location.created_at','desc');
  }

  public function getReportDocumentSummary()
  {
    return Batch::with([
            'branch:id,new_bchdept_code,name,company_id',
            'branch.company:id,name,business_unit_id',
            'branch.company.business_unit:id,bu_code_alpha'
          ])
          // ->selectRaw('
          //   branch_id,
          //   GROUP_CONCAT(batches.id) as id,
          //   GROUP_CONCAT(DISTINCT batches.document_type) as document_type,
          //   GROUP_CONCAT(DISTINCT batches.name) as name,
          //   DATE_FORMAT(document_date, "%Y-%m") as month_year
          // ')
          // ->groupBy('month_year','branch_id')
          // ->orderBy('month_year', 'desc')
          // ->first();
          ->selectRaw('
            branch_id,
            GROUP_CONCAT(batches.id) as id,
            GROUP_CONCAT(locations.name) as locations,
            GROUP_CONCAT(z005_business_units.branches.id) as branches,
            DATE_FORMAT(document_date, "%Y-%m") as month_year,
            DATE_FORMAT(GROUP_CONCAT(batches.created_at), "%Y-%m-%d") as created_at
          ')
          ->join('batch_location', 'batches.id', '=', 'batch_location.batch_id')
          ->join('locations', 'batch_location.location_id', '=', 'locations.id')
          ->join('z005_business_units.branches', 'batches.branch_id', '=', 'branches.id')
          ->whereYear('document_date', 2022)
          ->orWhereYear('document_date', 2023)
          //   ->whereIn('bu_code_alpha', ['RF','IB'])
          ->groupBy('month_year','branch_id')
          ->orderBy('id', 'desc')
          ->get();
  }
}


    // ********************************************************
    // SAMPLE CODE....DONT REMOVE....FUTURE CODE....WARNING....
    // ********************************************************
    // return Batch::with([
    //         'branch:id,new_bchdept_code,name,company_id',
    //         'branch.company:id,name,business_unit_id',
    //         'branch.company.business_unit:id,bu_code_alpha'
    //       ])
    //       ->selectRaw('
    //         branch_id,
    //         GROUP_CONCAT(batches.id) as id,
    //         GROUP_CONCAT(locations.name) as locations,
    //         GROUP_CONCAT(z005_business_units.branches.id) as branches,
    //         DATE_FORMAT(document_date, "%Y-%m") as month_year,
    //         DATE_FORMAT(GROUP_CONCAT(batches.created_at), "%Y-%m-%d") as created_at
    //       ')
    //       ->join('batch_location', 'batches.id', '=', 'batch_location.batch_id')
    //       ->join('locations', 'batch_location.location_id', '=', 'locations.id')
    //       ->join('z005_business_units.branches', 'batches.branch_id', '=', 'branches.id')
    //       ->groupBy('month_year','branch_id')
    //       ->orderBy('id', 'desc')
    //       ->get();
