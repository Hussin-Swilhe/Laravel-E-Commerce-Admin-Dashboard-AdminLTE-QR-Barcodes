@extends('Layouts.master')

@section('content')
<link rel="stylesheet" href="https://cdn.datatables.net/2.3.3/css/dataTables.dataTables.min.css">

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="https://cdn.datatables.net/2.3.3/js/dataTables.min.js"></script>

<div class="container" style="margin-top: 15%;margin-left: 70%;">
      <a href="/addCustomer" class="btn btn-success mt-4 float-left"><i class="fas fa-plus"></i> {{ __('strings.Add Customer') }}</a>
<table id="myTable" class="display">
    <thead>
        <tr>
            <th>{{ __('strings.ID') }}</th>
            <th>{{ __('strings.Name') }}</th>
            <th>{{ __('strings.Image') }}</th>
            <th>{{ __('strings.Actions') }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($Customers as $item)
        <tr>
            <td>{{$item->id}}</td>
            <td>{{$item->name}}</td>
                <td><img src="{{$item->imagePath}}" width="30" height="30"></td>
                  <td>
                        <a href="/addCustomerImages/{{$item->id}}/{{ $item->category_id }}" class="btn btn-outline-light btn-dark"><i class="fas fa-poll"></i> {{ __('strings.Add post') }}</a>
                        @if(Auth::user() && Auth::user()->role=='SuparAdmin' )
                     <a href="/editCustomer/{{$item->id}}" class="btn btn-primary"><i class="fas fa-edit"></i> {{ __('strings.Edit') }}</a>
                            <form action="{{url('/removeCustomer/' . $item->id)}}" method="POST" style="display: inline;"
                                onsubmit="return confirm('{{ __('strings.Are you sure?') }}');">
                                @csrf @method('Delete')
                                <button class="btn btn-danger"><i class="fas fa-trash"></i> {{ __('strings.Delete') }}</button>
                            </form>
                            @endif
                  </td>
        </tr>
          @endforeach
    </tbody>
</table>
</div>
<script>
$(document).ready( function () {
   let table = new DataTable('#myTable', {
       "lengthChange": false,
        "pageLength": 4,
   });
} );
</script>

@endsection

