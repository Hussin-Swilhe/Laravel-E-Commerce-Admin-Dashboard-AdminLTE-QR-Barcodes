@extends('adminlte::page')
@section('content')

<div class="container mt-5 mb-5" style="text-align: center">

    {{-- تنبيه نجاح إن وجد --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('CustomerImages.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- تعبئة تلقائية للربط --}}
        <input type="hidden" name="Customer_id"  value="{{ $Customers->id }}">
        <input type="hidden" name="category_id" value="{{ $category->id }}">

        <div class="row mt-5 mb-5">

            <div class="col-10 pt-3 mx-auto">
                <input type="file" class="form-control" name="post_image" id="post_image" required>
                <span class="text-danger">@error('post_image') {{ $message }} @enderror</span>
            </div>

            <div class="col-10 pt-3 mx-auto">
                <textarea class="form-control" name="post_des" id="post_des" rows="3"
                          placeholder="Description (optional)"></textarea>
                <span class="text-danger">@error('post_des') {{ $message }} @enderror</span>
            </div>

            <div class="col-10 pt-3 mx-auto">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>

        </div>
    </form>

    {{-- (اختياري) عرض الصور الموجودة لهذا المنتج --}}
    @if(isset($CustomerImages) && $CustomerImages->count())
        <div class="row mt-4">
            @foreach ($CustomerImages as $item)
                <div class="col-12 col-sm-6 col-lg-4 mb-3">
                    <img class="img-fluid rounded shadow-sm" src="{{ asset($item->post_image) }}" alt="">
                    <p class="mt-2">{{ $item->post_des }}</p>

                    <form action="{{ route('CustomerImages.destroy', $item->id) }}"
                          method="POST" onsubmit="return confirm('Are you sure?');">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Delete</button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif

</div>
@endsection
