<html>
<style type="text/css">
  table.gridtable{
    font-family: verdana,arial,sans-serif;
    font-size:10px;
    color:#333333;
    border-width: 1px;
    border-color: #666666;
    border-collapse: collapse;
    width:100%;
    word-break: break-all;
    white-space: normal;
  }
  table.gridtable th{
    border-width: 0.5px;
    padding: 2px;
    border-style: solid;
    border-color: #666666;
    background-color: #24529c;
    color:#ffffff;
  }

  table.gridtable td {
    border-width: 0.5px;
    padding: 2px;
    border-style: solid;
    border-color: #666666;
    background-color: #ffffff;
  }
  
  @page {
    header: page-header;
    footer: page-footer;
  }


</style>
<body>


	<table style="width: 100%; padding-top: 95px; font-family: verdana,arial,sans-serif;">
    <tr>
      <td style="width: 80%; font-size: 11px; text-transform: uppercase;">  </td>
      <td style="width: 20%; font-size: 11px; text-transform: uppercase;"> {{ $data->reference_number }} </td>
    </tr>
  </table>
	<table style="width: 100%; padding-top: 55px; font-family: verdana,arial,sans-serif;">
    <tr>
      <td style="width: 15%; font-size: 11px;"> DOCUMENT NAME: </td>
      <td style="width: 50%; font-size: 11px; border-bottom: 1px solid black; text-transform: uppercase;"> MONTHLY BRANCH DOCUMENT </td>
      <td style="width: 15%; font-size: 11px; padding-left: 15px;"> DEPARTMENT: </td>
      <td style="width: 20%; font-size: 11px; border-bottom: 1px solid black; text-transform: uppercase;"> DOCUMENT ARCHIVE </td>
    </tr>
    <tr>
      <td style="width: 15%; font-size: 11px;"> DOCUMENT TYPE: </td>
      <td style="width: 50%; font-size: 11px; border-bottom: 1px solid black; text-transform: uppercase;"> FINANCIAL DOCUMENT </td>
      <td style="width: 15%; font-size: 11px; padding-left: 15px;"> PREPARED BY: </td>
      <td style="width: 20%; font-size: 11px; border-bottom: 1px solid black; text-transform: uppercase;"> {{ $data->received_by }} </td>
    </tr>
    <tr>
      <td style="width: 15%; font-size: 11px;"> DOCUMENT DATE: </td>
      <td style="width: 50%; font-size: 11px; border-bottom: 1px solid black; text-transform: uppercase;"> {{ Carbon\Carbon::parse($data->batch->document_date)->format('m-y') }} </td>
      <td style="width: 15%; font-size: 11px; padding-left: 15px;"> RECEIVED FROM: </td>
      <td style="width: 20%; font-size: 11px; border-bottom: 1px solid black; text-transform: uppercase;"> {{ $data->submitted_by }} </td>
    </tr>
    <tr>
      <td style="width: 15%; font-size: 11px;"> BUSINESS UNIT: </td>
      <td style="width: 50%; font-size: 11px; border-bottom: 1px solid black; text-transform: uppercase;">
        [{{ $data->batch->branch->company->business_unit->new_business_unit_alpha }}] {{ $data->batch->branch->company->business_unit->name }}
      </td>
      <td style="width6: 15%; font-size: 11px; padding-left: 15px;"> DATE RECEIVED: </td>
      <td style="width: 20%; font-size: 11px; border-bottom: 1px solid black; text-transform: uppercase;"> {{ Carbon\Carbon::parse($data->created_at)->format('F d, Y') }} </td>
    </tr>
		<tr>
      <td style="width: 15%; font-size: 11px;"> COMPANY: </td>
      <td style="width: 50%; font-size: 11px; border-bottom: 1px solid black; text-transform: uppercase;">
        [{{ $data->batch->branch->company->code }}] {{ $data->batch->branch->company->name }}
      </td>
      <td style="width: 15%; font-size: 11px; padding-left: 15px;"> LOCATION: </td>
      <td style="width: 20%; font-size: 11px; border-bottom: 1px solid black; text-transform: uppercase;"> {{ $data->location }} </td>
		</tr>
		<tr>
      <td style="width: 15%; font-size: 11px;"> STORE CODE: </td>
      <td style="width: 50%; font-size: 11px; border-bottom: 1px solid black; text-transform: uppercase;"> [{{ $data->batch->branch->new_bchdept_code }}] {{ $data->batch->branch->name }} </td>
      <td style="width: 15%; font-size: 11px; padding-left: 15px;"> REMARKS: </td>
      <td style="width: 20%; font-size: 11px; border-bottom: 1px solid black; text-transform: uppercase;"> {{ ($data->remarks) ? $data->remarks : "N/A" }} </td>
		</tr>
    <tr>
      <td style="width: 15%; font-size: 11px;"> ATTACHMENT/S: </td>
      <td style="width: 50%; font-size: 11px; border-bottom: 1px solid black; text-transform: uppercase;">
        @foreach($data->batch->attachments as $attachment)
          @if($loop->iteration == 1)
          [ {{ $attachment->description }} ]
          @else
          , [ {{ $attachment->description }} ]
          @endif
        @endforeach
      </td>
      <td style="width: 15%; font-size: 11px; padding-left: 15px;"> </td>
      <td style="width: 20%; font-size: 11px; solid black; text-transform: uppercase;">  </td>
    </tr>
	</table>

  <htmlpagefooter name="page-footer">
    <table style="font-family: verdana,arial,sans-serif;font-size:12px;width:100%;">
      <tr>
        <td style="text-align:left; width:30%;"><?php echo date("M. d, Y h:i:s a"); ?></td>
        <td style="text-align:center; width:50%;">  </td>
        <td style="text-align:right;width:20%;">Page {PAGENO} of {nb}</td>
      </tr>
    </table>
  </htmlpagefooter>
</body>
</html>
