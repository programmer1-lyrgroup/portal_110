<table>
	<tr>
		<th rowspan="2"></th>
		<th colspan="9" height="14"></th>
	</tr>
	<tr>
		<td colspan="9">EMPLOYEE SUMMARY</td>
	</tr>
	<tr>
		<td width="25" style="background-color:#d5d6d7;font-weight:bold;text-align:center;"><b>LASTNAME</b></td>
		<td width="25" style="background-color:#d5d6d7;font-weight:bold;text-align:center;"><b>FIRSTNAME</b></td>
		<td width="25" style="background-color:#d5d6d7;font-weight:bold;text-align:center;"><b>MIDDLENAME</b></td>
		<td width="10" style="background-color:#d5d6d7;font-weight:bold;text-align:center;"><b>GENDER</b></td>
		<td width="13" style="background-color:#d5d6d7;font-weight:bold;text-align:center;"><b>MOBILENO</b></td>
		<td width="13" style="background-color:#d5d6d7;font-weight:bold;text-align:center;"><b>TELNO</b></td>
		<td width="16" style="background-color:#d5d6d7;font-weight:bold;text-align:center;"><b>EMAIL</b></td>
		<td width="15" style="background-color:#d5d6d7;font-weight:bold;text-align:center;"><b>RELIGION</b></td>
		<td width="13" style="background-color:#d5d6d7;font-weight:bold;text-align:center;"><b>CIVILSTATUS</b></td>
		<td width="15" style="background-color:#d5d6d7;font-weight:bold;text-align:center;"><b>BIRTHDATE</b></td>
	</tr>
    @foreach($rs as $row)
        <tr>
            <td>{{ $row->LASTNAME }}</td>
            <td>{{ $row->FIRSTNAME }}</td>
			<td>{{ $row->MIDDLENAME }}</td>
			<td>{{ $row->GENDER }}</td>
			<td>{{ $row->MOBILENO }}</td>
			<td>{{ $row->TELNO }}</td>
			<td>{{ $row->EMAIL }}</td>
			<td>{{ $row->RELIGION }}</td>
			<td>{{ $row->CIVILSTATUS }}</td>
			<td>{{ $row->BIRTHDATE }}</td>
        </tr>
    @endforeach
</table>