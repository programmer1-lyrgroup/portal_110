<table border="1">
  <thead>
    <tr>
      <th> No. </th>
      <th> ARR NUMBER </th>
      <th> ARR DATE </th>
      <th> MONTH </th>
      <th> YEAR </th>
      <th> STORED CODE </th>
      <th> ATTACHMENTS </th>
      <th> SUBMITTED BY </th>
      <th> RECEIVED BY </th>
      <th> ENCODED AT </th>
    </tr>
  </thead>
  <tbody>
    @foreach($transactions as $transaction)
      <tr>
        <td> {{ $loop->iteration }} </td>
        <td> {{ $transaction->reference_number }} </td>
        <td> {{ Carbon\Carbon::parse($transaction->reference_date)->format('Y-m-d') }} </td>
        <td> {{ Carbon\Carbon::parse($transaction->batch->document_date)->format('m') }} </td>
        <td> {{ Carbon\Carbon::parse($transaction->batch->document_date)->format('Y') }} </td>
        <td> [{{ $transaction->batch->branch->new_bchdept_code }}] {{ $transaction->batch->branch->name }} </td>
        <td> {{ $transaction->batch->attachments_count }} </td>
        <td> {{ $transaction->submitted_by }} </td>
        <td> {{ $transaction->received_by }} </td>
        <td> {{ Carbon\Carbon::parse($transaction->created_at)->format('Y-m-d') }} </td>
      </tr>
    @endforeach
  </tbody>
</table>
