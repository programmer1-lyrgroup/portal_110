<?php 
	$logo =  public_path('media/logos/lyr_logo.png');
?>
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
	<table style="width:100%;">
		<tr>
			<td style="width:50px;border-spacing:0px;" rowspan="2">
				<img src="<?php echo $logo; ?>" alt="LYR Logo" style="width:40px;height:32px" />
			</td>
			<td style="font-size:12px;border-spacing:0px;margin:0px;padding:0px;">LYR MARKETING & FURNITURE CENTER</td>
		</tr>
		<tr>
			<td style="font-size:10px;border-spacing:0px;margin:0px;padding:0px;">2nd Floor LYR Bldg. 3, Gante Avenue, Magugpo West, Tagum City</td>
		</tr>
		<tr>
			<td style="width:50px;">&nbsp;</td>
			<td style="font-size:10px;"><b>LIST OF EMPLOYEE</b></td>
		</tr>
	</table>
	<table class="gridtable">
		<tr>
			<th>LAST NAME</th>
			<th>FIRST NAME</th>
			<th>MIDDLE NAME</th>
			<th>GENDER</th>
			<th>POSITION</th>
			<th>STATUS</th>
			<th>RESPONSIBLE</th>
			<th>LAST UPDATE</th>
		</tr>
		<?php
			foreach($rsList as $row){
				echo "
					<tr>
						<td>$row->LASTNAME</td>
						<td>$row->FIRSTNAME</td>
						<td>$row->MIDDLENAME</td>
						<td>$row->GENDER</td>
						<td>$row->EMPPOSITION</td>
						<td>$row->EMPSTATUS</td>
						<td>$row->RESPONSIBLE</td>
						<td>$row->LASTUPDATE</td>
					</tr>
				";
			}
		?>
	</table>
	<htmlpagefooter name="page-footer">
		<table style="font-family: verdana,arial,sans-serif;font-size:10px;width:100%;">
			<tr>
				<td style="text-align:left;width:30%;"><?php echo date("M. d, Y h:i:s a"); ?></td>
				<td style="text-align:center;">LIST OF EMPLOYEE</td>
				<td style="text-align:right;width:30%;">Page {PAGENO}</td>
			</tr>
		</table>
	</htmlpagefooter>
</body>
</html>