@extends('adminlte::page')

@section('content')


    <div class="Customer-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3><span class="orange-text">Edit</span> Customer</h3>

                    </div>
                </div>
            </div>
            <div class="col-lg-12 mb-5 mb-lg-0">
                <div class="form-title">

                </div>
                <div id="form_status"></div>
                <div class="contact-form">
                    <form method="POST" enctype="multipart/form-data" action="/storeCustomer" id="fruitkha-contact">
                        @csrf
                        <p>
                            <input type="hidden" required style="width:100%" placeholder="Name" name="id" id="id"
                                value="{{$Customer->id}}">

                            <input type="text" required style="width:100%" placeholder="Name" name="name" id="name"
                                value="{{$Customer->name}}">
                            <span class="text-danger">
                                @error('name')
                                    {{$message}}
                                @enderror
                            </span>
                        </p>

                        <p><textarea name="description" required id="description" cols="30" rows="10"
                                placeholder="Description">{{$Customer->description}}</textarea></p>
                        <span class="text-danger">
                            @error('description')
                                {{$message}}
                            @enderror
                        </span>

                        <p>
                            <select class="form-control" name="category_id" id="category_id" required>
                                <option value="" disabled selected>Choose Category</option>
                                @foreach ($allCategories as $item)
                                    @if ($item->id == $Customer->category_id)
                                        <option value="{{$item->id}}" selected>{{$item->name}} </option>
                                    @else
                                        <option value="{{$item->id}}">{{$item->name}} </option>
                                    @endif

                                @endforeach
                            </select>
                            <span class="text-danger">
                                @error('category_id')
                                    {{$message}}
                                @enderror
                            </span>
                        </p>

                        <p>
                            <input type="file" class="form-control" name="imagePath" id="imagePath">
                            <img src="{{asset($Customer->imagePath)}}" width="200" height="200">
                             <span class="text-danger">
                                @error('imagePath')
                                    {{$message}}
                                @enderror
                            </span>
                        </p>




                        <p><input type="submit" value="Submit"></p>
                    </form>
                </div>
            </div>

        </div>
    </div>




@endsection
