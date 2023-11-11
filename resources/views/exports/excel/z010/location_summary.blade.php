<table border="1">
  <thead>
    <tr>
      <th> No. </th>
      <th> NAME </th>
      <th> STORED CODE </th>
      <th> ARR </th>
      <th> MONTH YEAR </th>
      <th> ATTACHMENTS </th>
    </tr>
  </thead>
  <tbody>
    {{ dump($locations->first()) }}
    @foreach($locations as $location)
      @php
        $total_attachment_count_per_location = 0;
        foreach ($location->batches as $batch){ $total_attachment_count_per_location += count($batch->attachments); }
      @endphp 
      @foreach($location->batches as $batch)
        @foreach($batch->attachments as $attachment)
          <tr>
            @if($loop->parent->iteration == 1 AND $loop->first) <td rowspan="{{ $total_attachment_count_per_location }}"> {{ $loop->parent->parent->iteration }} </td> @endif 
            @if($loop->parent->iteration == 1 AND $loop->first) <td rowspan="{{ $total_attachment_count_per_location }}"> {{ $location->name }} </td> @endif
            @if($loop->iteration == 1 AND $loop->first)
              <td rowspan="{{ $loop->count }}"> [{{ $batch->branch->new_bchdept_code }}] {{ $batch->branch->company->name }} {{ $batch->branch->name }} </td>
            @endif
            @if($loop->iteration == 1 AND $loop->first) <td rowspan="{{ $loop->count }}"> {{ $batch->transactions->first()->reference_number }} </td>  @endif
            @if($loop->iteration == 1 AND $loop->first) <td rowspan="{{ $loop->count }}"> {{ Carbon\Carbon::parse($batch->document_date)->format('m-Y') }} </td> @endif
            <td> {{ $attachment->description }}</td>
          </tr>
        @endforeach
      @endforeach
    @endforeach
  </tbody>
</table>
