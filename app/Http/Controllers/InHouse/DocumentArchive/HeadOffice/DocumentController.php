<?php

namespace App\Http\Controllers\InHouse\DocumentArchive\HeadOffice;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\External\HTMLObjectSuffix;

use App\External\GraphQLApiURL;
use GuzzleHttp\Client;

use Carbon\Carbon;
use Auth;
use PDF;
use Storage;

class DocumentController extends Controller
{
  public function index()
  {
    $ObjectSuffix = HTMLObjectSuffix::get_HTMLObjectSuffix();

    return view('in_house.DocumentArchive.HeadOffice.Document.documents', compact('ObjectSuffix'));
  }

  public function show($document_id)
  {
    $ObjectSuffix = HTMLObjectSuffix::get_HTMLObjectSuffix();

    return view('in_house.DocumentArchive.HeadOffice.Document.document_details', compact('ObjectSuffix','document_id'));
  }

  public function print_summary_report()
  {
    $client = new Client();
    $graphqlEndpoint = GraphQLApiURL::get_url();
    $date_start = Carbon::now()->startOfDay()->format('Y-m-d');
    $date_end = Carbon::now()->endOfDay()->format('Y-m-d');

    $query = <<<GQL
      query {
        HO_Archive_Document_Lists(
          date_created_from:"$date_start"
          date_created_to:"$date_end"
          subject:""
          ref_no: ""
          file_visibility: null
          business_unit_code: null
          first:10000
          page:1
          order_by:[{column:"hoDoc.created_at", order:DESC}]
        ){
          paginatorInfo{ count, currentPage, total}
          data{ ho_document_id, archive_no, category, business_unit, business_unit_code, branch_name, ref_no, memo_date, subject, file_visibility, date_effectivity, date_expiration, status, date_deactivated, deactivated_by, deactivation_reason }
        }
      }
    GQL;

    $response = $client->request('POST', $graphqlEndpoint, [
      'headers' => [ "Authorization" => "Bearer ". Auth::user()->sanctum_key_id ."|". Auth::user()->sanctum_key_value ],
      'json' => [ 'query' => $query ]
    ]);

    $data = [ 'data' => optional(json_decode($response->getBody()->getContents()))->data->HO_Archive_Document_Lists->data ];

    $pdf = PDF::loadView(
      'exports.pdf.inhouse.ho_document_archive_day_end_summary',
      $data, [],
      [
        'margin_left'          => 10,
        'margin_right'         => 10,
        'margin_top'           => 10,
        'margin_bottom'        => 10,
        'margin_header'        => 0,
        'margin_footer'        => 5,
        'title'                => 'List of Employee',
        'author'               => 'LGC Portal',
        'format'               => 'Letter',
        'orientation'          => 'L',
        'watermark'            => '@lyr.com.ph. All Rights Reserved.',
        'show_watermark'       => true
      ]
    );

    $pdf->SetProtection(['print'], '', 'MyPassword');
    $NEW_FILE_NAME  =  uniqid() . 'empPDF' . Auth::user()->EMPID . '.pdf';
    $dest = Storage::disk('portal_public')->getDriver()->getAdapter()->getPathPrefix() . '/tmp/pdf/' . $NEW_FILE_NAME;
    $pdf->save($dest);

    return response()->success($NEW_FILE_NAME);
  }

  public function print_details(Request $request)
  {
    $client = new Client();
    $graphqlEndpoint = GraphQLApiURL::get_url();
    $document_id = $request->ho_document_id;

    $query = <<<GQL
      query{
        HO_Archive_Document_Get(ho_document_id: 24) {
          ho_document_id
          archive_no
          control_no
          category
          business_unit
          branch_name
          branch_w_company
          ref_no
          ref_type
          file_location
          file_visibility
          memo_date
          subject
          date_effectivity
          date_expiration
          remarks
          status
          publicFiles
          deactivation_reason
          date_deactivated
          deactivated_by
          deactivation_control_no
        }
      }
    GQL;

    $response = $client->request('POST', $graphqlEndpoint, [
      'headers' => [ "Authorization" => "Bearer ". Auth::user()->sanctum_key_id ."|". Auth::user()->sanctum_key_value ],
      'json' => [ 'query' => $query ]
    ]);

    $data = [ 'data' => optional(json_decode($response->getBody()->getContents()))->data ];

    return response()->success($data);

    $pdf = PDF::loadView(
      'exports.pdf.inhouse.ho_document_archive_day_end_summary',
      $data, [],
      [
        'margin_left'          => 10,
        'margin_right'         => 10,
        'margin_top'           => 10,
        'margin_bottom'        => 10,
        'margin_header'        => 0,
        'margin_footer'        => 5,
        'title'                => 'List of Employee',
        'author'               => 'LGC Portal',
        'format'               => 'Letter',
        'orientation'          => 'L',
        'watermark'            => '@lyr.com.ph. All Rights Reserved.',
        'show_watermark'       => true
      ]
    );

    $pdf->SetProtection(['print'], '', 'MyPassword');
    $NEW_FILE_NAME  =  uniqid() . 'empPDF' . Auth::user()->EMPID . '.pdf';
    $dest = Storage::disk('portal_public')->getDriver()->getAdapter()->getPathPrefix() . '/tmp/pdf/' . $NEW_FILE_NAME;
    $pdf->save($dest);

    return response()->success($NEW_FILE_NAME);
  }
}
