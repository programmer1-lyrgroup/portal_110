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
  <table class="gridtable">
    <tr>
      <th> NO. </th>
      <th> TRANSACTION NO. </th>
      <th> TRANSACTION DATE </th>
      <th> BRANCH CODE </th>
      <th> DOCUMENT DATE </th>
      <th> TYPE </th>
      <th> PREPARED BY </th>
      <th> SUBMITTED BY </th>
    </tr>
    @foreach($data as $transaction)
      <tr>
        <td style="width: 5%;"> {{ $loop->iteration }} </td>
        <td style="width: 14%;"> {{ $transaction->reference_number }} </td>
        <td style="width: 16%;"> {{ Carbon\Carbon::parse($transaction->reference_date)->format('m-d-Y') }} </td>
        <td style="width: 14%;"> {{ $transaction->groups->first()->branch_code }} </td>
        <td style="width: 14%;"> {{ Carbon\Carbon::parse($transaction->groups->first()->month_year)->format('F Y') }} </td>
        <td style="width: 9%;"> {{ $transaction->type }} </td>
        <td style="width: 14%;"> {{ $transaction->received_by }} </td>
        <td style="width: 14%;"> {{ $transaction->submitted_by }} </td>
      </tr>
    @endforeach
  </table>
  <htmlpagefooter name="page-footer">
    <table style="font-family: verdana,arial,sans-serif;font-size:12px;width:100%;">
      <tr>
        <td style="text-align:left; width:30%;"><?php echo date("M. d, Y h:i:s a"); ?></td>
        <td style="text-align:center;">  </td>
        <td style="text-align:right;width:30%;">Page {PAGENO} of {nb}</td>
      </tr>
    </table>
  </htmlpagefooter>
</body>
</html>