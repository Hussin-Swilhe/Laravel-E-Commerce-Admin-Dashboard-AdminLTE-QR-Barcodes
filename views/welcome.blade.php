@extends('Layouts.master')

@section('content')
    <!-- Customer section -->
    <div class="container" style="margin-top: 30%;margin-left: 70%;">


        <div class="Customer-grid ">
            <div class="row g-1 ">
                @foreach ($categories as $item)
                    <div class="col-4 d-flex text-center">
                        <div class="single-Customer-item flex-fill">
                            <div class="Customer-image ml-5" style="border-radius: 50%;">
                                <a href="{{route('prods', ['catId' => $item->id])}}"><img src="{{asset($item->imagePath)}}"
                                        style="height: 150px; width:auto; " alt=""></a>
                            </div>
                            <h4 style="margin-left: 20%">{{$item->name}}</h4>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </div>
    <!-- end Customer section -->

@endsection
