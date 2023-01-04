<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use Illuminate\Support\Str;

use App\Models\DocumentArchive\IncomingModel;
use App\Models\DocumentArchive\OutgoingModel;
use App\Models\DocumentArchive\DocumentModel as Old_DocumentModel;
use App\Models\DocumentArchive\DocumentIncomingModel;
use App\Models\DocumentArchive\DocumentLocationModel;
use App\Models\DocumentArchive\DocumentContentModel;
use App\Models\DocumentArchive\LibraryModel as Old_LibraryModel;

use App\Models\DocumentArchive\Audit\LibraryModel as PDA_Audit_LibraryModel;
use App\Models\DocumentArchive\Audit\GroupModel as PDA_Audit_GroupModel;
use App\Models\DocumentArchive\Audit\DocumentModel as PDA_Audit_DocumentModel;
use App\Models\DocumentArchive\Audit\TransactionModel as PDA_Audit_TransactionModel;
use App\Models\DocumentArchive\Audit\DocumentTransactionModel as PDA_Audit_DocumentTransactionModel;

use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
  /**
   * Seed the application's database.
   *
   * @return void
   */
  public function run()
  {
    // \App\Models\User::factory(10)->create();

    /*
     * <><><><><><><><><><><><><><><><><><><><><><>
     ****** PHYSICAL DOCUMENT ARCHIVE AUDIT *******
     * <><><><><><><><><><><><><><><><><><><><><><>
     */

    // DATA TO BE SEED SETUP
    $PDA_Audit_seed = false;
    $PDA_Audit_transaction_quantity = 4;
    $PDA_Audit_group_per_transaction = 3;
    $PDA_Audit_document_per_group = 5;

    // Arrays
    $PDA_Audit_libraries = [];
    $PDA_Audit_groups = [];
    $PDA_Audit_documents = [];
    $PDA_Audit_transactions = [];
    $PDA_Audit_document_transaction_pivot = [];
    $PDA_Audit_group_transaction_pivot = [];

    // EXTERNAL DATABASE
    $PDA_Audit_branch_codes = [
      'AD','ADM','AT','BCS','BCST','2H','BMPO','BMT','LLD','LLT',
      'LCB','LCBA','LCCT','LCG','LCM','LCMA','LCMK','LCML','LCMR','LCR',
      'LCS','LCST','LCT','LCTA','LCW1','LCW2','LCW3','LC','LD','LDG',
      'LN','LT','MCM','MCS','MCT','MCTD','MCU','RSCA','RSD','RSPA','RSPO','RST'
      ];
    
    // LIBRARY DATA 
    $PDA_Audit_group_no = [1];
    $PDA_Audit_parent_codes = ['xxxxxxxxx1'];
    $PDA_Audit_lib_codes = [];
    $PDA_Audit_descriptions = [
        'AGING',
        'CASH FLOW',
        'CASH INVOICE',
        'CASH RETURN SLIP',
        'CASH VOUCHER',
        "CASHIER'S CASH FLOW",
        'CHARGE INVOICE',
        'CLOSED ACCOUNT LEDGER',
        'COLLECTION RECEIPTS',
        'DAILY CASH COLLECTION REPORT',
        'DAILY PROOF SHEET',
        'DAILY SALES AND INVENTORY',
        'DELIVERY RECEIPTS (QUALITY TESTING)',
        'DEPOSIT SLIP',
        'DISBURSEMENT SUMMARY',
        'FIELD AUDIT DOCUMENTS',
        'FRONT-END CASHERING',
        'JOB ORDER',
        'JOURNAL VOUCHER',
        'KEY ACCOUNTS DEPART.',
        'MANAGERIAL AND COLLECTORS INCENTIVES',
        "MANAGER'S CASH FLOW",
        'MENT INCENTIVES',
        'MONTHLY SUMMARY REPORT OF THE AGENT',
        'OFFICIAL RECEIPTS',
        'PETTY CASH VOUCHER',
        'PROCESSING LIQUIDATION',
        'PROVISIONAL RECEIPT',
        'PURCHASE BOOK ENGINE OIL',
        'PURCHASE BOOK LPG',
        'SALES CHARGE',
        'SHIFT SALES',
        'SPUTTING OF ACCOUNTS',
        'TRANSFER VOUCHERS',
        'VOLLUMER SUMMARY'];

    // LIBRARY SEEDER (DEFAULT)
    for ($o=1; $o <= count($PDA_Audit_descriptions); $o++) { 
      $PDA_Audit_lib_code = "PDAA_DT_".$o;
      array_push($PDA_Audit_lib_codes,$PDA_Audit_lib_code);
      $PDA_Audit_libraries[] = [
        'GroupNo' => $PDA_Audit_group_no[0],
        'ParentCode' => $PDA_Audit_parent_codes[0],
        'LibCode' => $PDA_Audit_lib_code,
        'Description' => $PDA_Audit_descriptions[$o-1], 
        'REMARKS' => '',
        'HLevel' => $o, 
        'MULTI' => 0
      ];
    }

    $PDA_Audit_library_data_chunks = array_chunk($PDA_Audit_libraries, 1000);
    foreach($PDA_Audit_library_data_chunks as $library_dato) {
      PDA_Audit_LibraryModel::insert($library_dato);
    }

    // preparing data for Transactions
    for ($t=0; $t < $PDA_Audit_transaction_quantity; $t++) {
      $PDA_Audit_transactions[] = [
        'reference_number' => 'rr#'. ($t + 1),
        'reference_date' => Carbon::now(),
        'code' => Str::uuid()->toString(),
        'type' => 'INCOMING',
        'received_by' => 'Mark D. Ncoder',
        'submitted_by' => 'Joy D. Passer',
        'remarks' => '',
        'encoder' => 208,
        'updatedby' => 208,
        'datecreated' => Carbon::now(), // if insert()
        'lastupdate' => Carbon::now() // if insert()
      ];

      // preparing data for Groups
      for ($f=0; $f < $PDA_Audit_group_per_transaction; $f++) { 
        $PDA_Audit_selected_branch = $PDA_Audit_branch_codes[mt_rand(0,41)];
        $PDA_Audit_selected_document_type = mt_rand(0,25);
        $PDA_Audit_groups[] = [
          'name' => $PDA_Audit_selected_branch.' ('.Carbon::now()->format("Y M").') '.$PDA_Audit_descriptions[$PDA_Audit_selected_document_type],
          // 'name' => $PDA_Audit_selected_branch.' ('.Carbon::now()->format("YYYY").') ',
          'document_type_libcode' => $PDA_Audit_lib_codes[$PDA_Audit_selected_document_type],
          'branch_code' => $PDA_Audit_selected_branch,
          'month_year' => Carbon::now(),
          'location' => 'location '. $f,
          'type' => 'FOLDER',
          'encoder' => 208,
          'updatedby' => 208,
          'datecreated' => Carbon::now(), // if insert()
          'lastupdate' => Carbon::now() // if insert()
        ];
        $PDA_Audit_group_transaction_pivot[] = [
          'group_id' => count($PDA_Audit_groups),
          'transaction_id' => count($PDA_Audit_transactions),
          'created_at' => Carbon::now(), // if insert()
          'updated_at' => Carbon::now() // if insert()  
        ];
        // preparing data for Documents
        for ($d=0; $d < $PDA_Audit_document_per_group; $d++) { 
          $PDA_Audit_documents[] = [
            'group_id' => count($PDA_Audit_groups),
            'reference_name' => 'series',
            'reference_number' => $d + 1,
            'status' => "IN",
            'encoder' => 208,
            'updatedby' => 208,
            'datecreated' => Carbon::now(), // if insert()
            'lastupdate' => Carbon::now() // if insert()  
          ];
          $PDA_Audit_document_transaction_pivot[] = [
            'document_id' => count($PDA_Audit_documents),
            'transaction_id' => count($PDA_Audit_transactions),
            'created_at' => Carbon::now(), // if insert()
            'updated_at' => Carbon::now() // if insert()  
          ];
        }
      }
    }

    if ($PDA_Audit_seed) {
      // creating groups
      $PDA_Audit_group_data_chunks = array_chunk($PDA_Audit_groups, 1000);
      foreach($PDA_Audit_group_data_chunks as $group_dato) {
        PDA_Audit_GroupModel::insert($group_dato);
      }

      // creating transactions
      $PDA_Audit_transaction_data_chunks = array_chunk($PDA_Audit_transactions, 1000);
      foreach($PDA_Audit_transaction_data_chunks as $transaction_dato) {
        PDA_Audit_TransactionModel::insert($transaction_dato);
      }

      // attaching documents to transaction
      $PDA_Audit_document_transaction_data_chunks = array_chunk($PDA_Audit_document_transaction_pivot, 1000);
      foreach($PDA_Audit_document_transaction_data_chunks as $document_transaction_dato) {
        PDA_Audit_DocumentTransactionModel::insert($document_transaction_dato);
      }

      // creating documents
      $PDA_Audit_document_data_chunks = array_chunk($PDA_Audit_documents, 1000);
      foreach($PDA_Audit_document_data_chunks as $document_dato) {
        PDA_Audit_DocumentModel::insert($document_dato);
      }
    }
  }
}
