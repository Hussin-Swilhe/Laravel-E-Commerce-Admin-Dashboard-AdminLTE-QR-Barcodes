@extends('adminlte::page')

@section('content')


    <div class="Customer-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3><span class="orange-text">Add</span> Customer</h3>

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
                            <input type="text" required style="width:100%" placeholder="Name" name="name" id="name"
                                value="{{old('name')}}">
                            <span class="text-danger">
                                @error('name')
                                    {{$message}}
                                @enderror
                            </span>
                        </p>

                        <p><textarea name="description" required id="description" cols="30" rows="10"
                                placeholder="Description">{{old('description')}}</textarea></p>
                        <span class="text-danger">
                            @error('description')
                                {{$message}}
                            @enderror
                        </span>

                        <p>
                            <select class="form-control" name="category_id" id="category_id" required>
                                <option value="" disabled {{old('category_id')? ' ': 'selected'}}>Choose Category</option>
                                @foreach ($allCatgories  as $item)
                                    <option value="{{$item->id}}"
                                        {{old('category_id')==$item->id ?'selected' : ''}}
                                        >{{$item->name}} </option>
                                @endforeach
                            </select>
                            <span class="text-danger">
                                @error('category_id')
                                    {{$message}}
                                @enderror
                            </span>
                        </p>



                        <p><input type="file" class="form-control" name="imagePath" id="imagePath">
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
