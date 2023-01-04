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

  td {
    text-align: center;
    text-transform: uppercase;
  }
  
  @page {
    header: page-header;
    footer: page-footer;
  }
</style>
<body>

  <div>
    <h4 style="font-family: verdana,arial,sans-serif;"> FILE ARCHIVE DAY-END REPORT [ {{ Carbon\Carbon::now()->format('F d, Y')}} ] </h4>
  </div>
  <table class="gridtable">
    <tr>
      <th> NO. </th>
      <th> ARCHIVE NO. </th>
      <th> CATEGORY </th>
      <th> BUSINESS UNIT </th>
      <th> BRANCH </th>
      <th> REFERENCE NO. </th>
      <th> REFERENCE DATE </th>
      <th> SUBJECT </th>
      <th> DATE EFFECTIVITY </th>
      <th> DATE EXPIRATION </th>
      <th> STATUS </th>
      <th> DATE DEACTIVATION </th>
      <th> DEACTIVATED BY </th>
      <th> DEACTIVATION REASON </th>
    </tr>
    @if(count($data) > 0)
      @foreach($data as $document)
        <tr>
          <td style="width: 2.5%;"> {{ $loop->iteration }} </td>
          <td style="width: 7.5%;"> {{ $document->archive_no }} </td>
          <td style="width: 7.5%;"> {{ $document->category }} </td>
          <td style="width: 9%;"> {{ $document->business_unit }} </td>
          <td style="width: 10%;"> {{ $document->branch_name }} </td>
          <td style="width: 7.5%;"> {{ $document->ref_no }} </td>
          <td style="width: 6%;"> {{ $document->memo_date }} </td>
          <td style="width: 7.5%;"> {{ $document->subject }} </td>
          <td style="width: 6%;"> {{ $document->date_effectivity }} </td>
          <td style="width: 6%;"> {{ $document->date_expiration }} </td>
          <td style="width: 7.5%;"> {{ $document->status }} </td>
          <td style="width: 7.5%;"> {{ $document->date_deactivated }} </td>
          <td style="width: 7.5%;"> {{ $document->deactivated_by }} </td>
          <td style="width: 7.5%;"> {{ $document->deactivation_reason }} </td>
        </tr>
      @endforeach
    @else
      <tr>
        <td colspan="14"> No Data Available! </td>
      </tr>
    @endif
  </table>
  <p style="font-family: verdana,arial,sans-serif; font-size:10px;"> /****** No data followed ******/ </p>
  
  <htmlpagefooter name="page-footer">
    <table style="font-family: verdana,arial,sans-serif;font-size:12px;width:100%;">
      <tr>
        <td style="text-align:left; width:30%;">
          @php
            $prepared_by = App\Models\DocumentArchive\Audit\External\EmployeeModel::find(Auth::user()->EMPID);
          @endphp
          PREPARED BY: {{ $prepared_by->FIRSTNAME }} {{ $prepared_by->LASTNAME }} </td>
        <td style="text-align:center;"> Page {PAGENO} of {nb} </td>
        <td style="text-align:right;width:30%;"> PRINTED AT: <?php echo date("M. d, Y h:i:s a"); ?></td>
      </tr>
    </table>
  </htmlpagefooter>
</body>
</html>