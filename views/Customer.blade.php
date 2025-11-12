@extends('Layouts.master')

@section('content')

<div class="container" style="margin-top: 15%;margin-left: 88%; object-position: center;">

    {{-- صندوق المنتجات مع سكرول عمودي --}}
    <div class="Customer-grid text-center">
        <div class="row g-4">
            @foreach ($Customers as $item)
                <div class="col-6 d-flex">
                    <div class="single-Customer-item flex-fill">
                        <div class="Customer-image ml-5">
                            <a href="{{ route('prodid',['catId'=>$item->category_id,'CustomerId'=>$item->id]) }}">
                                <img src="{{ asset($item->imagePath) }}" class="Customer-thumb" alt="">
                            </a>
                        </div>
                        <h4>{{ $item->name }}</h4>
                        <p>{{ $item->description }}</p>

                       <a href="{{ route('userdata.create', ['category' => $item->category_id, 'Customer' => $item->Customer_id]) }}"
                               class="btn btn-primary mb-2">
                                Register now
                            </a>


                    </div>
                </div>
            @endforeach
        </div>
    </div>

</div>

@endsection

<style>
svg{ height:50px !important; }

/* صندوق الشبكة */
.Customer-grid{
    max-height: 80%;
    max-width: 500px;   /* حد أقصى للطول قبل ما يطلع سكرول */
    overflow-y: auto;
    overflow-x: hidden;
    padding-right: 5px; /* مساحة صغيرة للسكرول */
}

/* صورة المنتج */
.Customer-thumb{
    width: 70%;
    height: 150px;
    object-fit: cover;
    display:block;
}

/* شكل الكرت */
.single-Customer-item{
    border-radius:12px;
    box-shadow:0 6px 18px rgba(0,0,0,.08);
    padding:16px;
    text-align:center;
}
</style>
