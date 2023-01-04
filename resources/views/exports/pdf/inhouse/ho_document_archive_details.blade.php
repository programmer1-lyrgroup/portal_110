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
  <table style="width: 100%; padding-top: 150px; font-family: verdana,arial,sans-serif;">
    <tr>
      <td style="width: 16%; font-size: 13px;"> BRANCH: </td>
      <td style="width: 84%; font-size: 13px; text-transform: uppercase;" colspan="3">
        
      </td>
    </tr>
    <tr>
      <td style="width: 16%; font-size: 13px;"> RECEIVED FROM: </td>
      <td style="width: 45%; font-size: 13px; text-transform: uppercase;">  </td>
      <td style="width: 16%; font-size: 13px;"> DATE RECEIVED: </td>
      <td style="width: 24%; font-size: 13px; text-transform: uppercase;">  </td>
    </tr>
    <tr>
      <td style="width: 16%; font-size: 13px;"> PREPARED BY: </td>
      <td style="width: 45%; font-size: 13px; text-transform: uppercase;">  </td>
      <td style="width: 16%; font-size: 13px;"> DOCUMENT DATE: </td>
      <td style="width: 24%; font-size: 13px; text-transform: uppercase;">  </td>
    </tr>
    <tr>
      <td style="width: 16%; font-size: 13px;"> LOCATION: </td>
      <td style="width: 84%; font-size: 13px; text-transform: uppercase;" colspan="3">  </td>
    </tr>
  </table>



 

  
  <table class="gridtable">
    <tr>
      <th> NO. </th>
      <th> DOCUMENT TYPE </th>
      <th> REMARKS </th>
    </tr>
    <tr>
      <td style="width: 3%;">   </td>
      <td style="width: 55%;">    </td>
      <td style="width: 42%;">   </td>
    </tr>
  </table>

 {{ $data->ho_document_id }}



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