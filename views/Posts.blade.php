@extends('Layouts.master')
<div style="width: 100%; min-height: 100%; background-color: wheat;">

@section('content')

    <div class="container" style="margin-top: 5%; margin-left: 5%;">

        {{-- نحدد المصدر: $CustomerImages أو $Customers --}}
        @php
            $items = isset($CustomerImages) ? $CustomerImages : $Customers;
        @endphp

        <div class="Customer-grid">
            <div class="row g-4">

                @forelse ($items as $item)
                    @php
                        // توحيد مسار الصورة
                        $raw  = $item->post_image ?? $item->imagePath ?? '';
                        $path = \Illuminate\Support\Str::of($raw)->replace('\\', '/')->__toString();
                        if ($path && !\Illuminate\Support\Str::startsWith($path, ['http://','https://','/','storage/','assets/'])) {
                            $path = 'storage/' . ltrim($path, '/');
                        }

                    @endphp

                     <div class="col-10 d-flex">

                    <div class="single-Customer-item flex-fill">

                        {{-- تحضير مسار الصورة بشكل سليم --}}
                        @php
                            $raw = $item->post_image ?? $item->imagePath ?? '';
                            // حوّل الباك سلاش إلى سلاش أمامي
                            $path = \Illuminate\Support\Str::of($raw)->replace('\\', '/')->__toString();

                            // لو المسار ليس URL كامل ولا يبدأ بـ /storage/ ولا assets/
                            if ($path && !\Illuminate\Support\Str::startsWith($path, ['http://','https://','/','storage/','assets/'])) {
                                $path = 'storage/' . ltrim($path, '/');
                            }
                        @endphp

                        <div class="  col-lg-11 mb-1">
                    <img class="img-fluid rounded shadow-sm" src="{{ asset($item->post_image) }}" alt="">
                    <p class="mt-2">{{ $item->post_des }}</p>


                </div>

                        {{-- الوصف --}}
                        <p class="mt-2">{{ $item->post_des ?? $item->description ?? '' }}</p>

 <a href="{{ route('userdata.create', ['category' => $item->category_id, 'Customer' => $item->Customer_id]) }}"
                               class="btn btn-primary mb-2">
                                Register now
                            </a>

                        {{-- حذف الصورة (خاص بالسوبر أدمن) --}}
                        @auth
                            @if (auth()->user()->role == 'SuparAdmin')
                                {{-- إن كان عندك راوت حذف صور منفصل استخدمه، وإلا علّق الزر --}}
                                <form action="{{ route('CustomerImages.destroy', $item->id) }}"
                                      method="POST" style="display:inline;"
                                      onsubmit="return confirm('Are you sure?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            @endif
                        @endauth
                    </div>
                </div>
                @empty
                    <div class="col-12"><p class="text-muted">No images found.</p></div>
                @endforelse

            </div>

            {{-- ترقيم الصفحات إذا المجموعة قابلة للترقيم --}}
            @if(method_exists($items, 'links'))
                <div class="mt-3">
                    {{ $items->links() }}
                </div>
            @endif
        </div>

    </div>
</div>
@endsection

<style>
svg{ height:50px !important; }

/* صندوق الشبكة */
.Customer-grid{
    max-height: 80%;
    max-width: 90%;
    text-align: center;
    overflow-y: auto;
    overflow-x: hidden;
    margin-left: 20%;
    padding-right: 5px;
    margin-top: 10%
}

/* صورة المنتج */
.Customer-thumb{
    width: 70%;
    object-fit: cover;
    display:block;
    margin:auto;
}

/* شكل الكرت */
.single-Customer-item{
    border-radius:12px;
    box-shadow:0 6px 18px rgba(0,0,0,.08);
    padding:16px;
    text-align:center;
}
</style>
