@extends('adminlte::page') {{-- أو Layout الأدمن عندك --}}

@section('content')
@if(auth()->user()->role == 'SuparAdmin')
<div class="container-fluid py-3">

    <h3 class="mb-3">طلبات التسجيل</h3>

    {{-- رسائل --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger mb-2">
            <ul class="mb-0">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- فلاتر --}}
    <form class="row g-2 mb-3" method="GET" action="{{ route('admin.requests') }}">
        <div class="col-md-3">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="بحث بالاسم/الهاتف">
        </div>

        {{-- فلتر الفئة --}}
        <div class="col-md-3">
            <select name="category_id" class="form-control">
                <option value="">كل الفئات</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- فلتر المنتج --}}
        <div class="col-md-3">
            <select name="Customer_id" class="form-control">
                <option value="">كل العملاء</option>
                @foreach($Customers as $prod)
                    <option value="{{ $prod->id }}" {{ request('Customer_id') == $prod->id ? 'selected' : '' }}>
                        {{ $prod->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary w-100">تطبيق</button>
        </div>
    </form>

    {{-- الجدول --}}
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>الاسم</th>
                    <th>الهاتف</th>
                    <th>العمر</th>
                    <th>النوع</th>
                    <th>الفئة</th>
                    <th>المؤسسة</th>
                    <th>النسبة/الصف</th>
                    <th>الحالة</th>
                    <th style="width:280px">التحقق/الإجراء</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $r)
                    <tr>
                        <td>{{ $r->id }}</td>
                        <td>{{ $r->full_name }}</td>
                        <td>{{ $r->phone }}</td>
                        <td>{{ $r->age }}</td>
                        <td>{{ $r->user_type === 'university' ? 'جامعي' : 'مدرسي' }}</td>
                        <td>{{ $r->category->name ?? $r->category_id }}</td>
                        <td>{{ $r->Customer->name ?? $r->Customer_id }}</td>
                        <td>
                            @if($r->user_type === 'university')
                                {{ $r->grade_percentage ? $r->grade_percentage.'%' : '-' }}
                            @else
                                {{ $r->school_grade ?? '-' }}
                            @endif
                        </td>
                        <td>
                            @php
                                $badge = match($r->status){
                                    'verified' => 'success',
                                    'rejected' => 'danger',
                                    default     => 'secondary'
                                };
                            @endphp
                            <span class="badge bg-{{ $badge }}">{{ $r->status }}</span>
                        </td>

                        <td>
                            {{-- تحقق --}}
                            <form class="d-inline-flex align-items-center gap-2" method="POST"
                                  action="{{ route('admin.requests.verify', $r->id) }}">
                                @csrf
                                <input type="hidden" name="action" value="verify">
                                <input type="text" name="code" maxlength="6" pattern="\d{6}"
                                       class="form-control form-control-sm" style="width:110px"
                                       placeholder="رمز 6 أرقام" required>
                                <button class="btn btn-sm btn-success">قبول</button>
                            </form>

                            {{-- رفض --}}
                            <form class="d-inline" method="POST"
                                  action="{{ route('admin.requests.verify', $r->id) }}"
                                  onsubmit="return confirm('هل أنت متأكد من رفض الطلب؟');">
                                @csrf
                                <input type="hidden" name="action" value="reject">
                                <button class="btn btn-sm btn-danger">رفض</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="text-center text-muted">لا توجد طلبات.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-2">
        {{ $requests->links() }}
    </div>

</div>
@elseif (auth()->user()->role == 'admin')

<div class="container-fluid py-3">

    <h3 class="mb-3">طلبات التسجيل</h3>

    {{-- رسائل --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger mb-2">
            <ul class="mb-0">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- الجدول --}}
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>الاسم</th>
                    <th>الهاتف</th>
                    <th>العمر</th>
                    <th>النوع</th>
                    <th>الفئة</th>
                    <th>المؤسسة</th>
                    <th>النسبة/الصف</th>
                    <th>الحالة</th>
                    <th style="width:280px">التحقق/الإجراء</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $r)
                    <tr>
                        <td>{{ $r->id }}</td>
                        <td>{{ $r->full_name }}</td>
                        <td>{{ $r->phone }}</td>
                        <td>{{ $r->age }}</td>
                        <td>{{ $r->user_type === 'university' ? 'جامعي' : 'مدرسي' }}</td>
                        <td>{{ $r->category->name ?? $r->category_id }}</td>
                        <td>{{ $r->Customer->name ?? $r->Customer_id }}</td>
                        <td>
                            @if($r->user_type === 'university')
                                {{ $r->grade_percentage ? $r->grade_percentage.'%' : '-' }}
                            @else
                                {{ $r->school_grade ?? '-' }}
                            @endif
                        </td>
                        <td>
                            @php
                                $badge = match($r->status){
                                    'verified' => 'success',
                                    'rejected' => 'danger',
                                    default     => 'secondary'
                                };
                            @endphp
                            <span class="badge bg-{{ $badge }}">{{ $r->status }}</span>
                        </td>

                        <td>
                            {{-- تحقق --}}
                            <form class="d-inline-flex align-items-center gap-2" method="POST"
                                  action="{{ route('admin.requests.verify', $r->id) }}">
                                @csrf
                                <input type="hidden" name="action" value="verify">
                                <input type="text" name="code" maxlength="6" pattern="\d{6}"
                                       class="form-control form-control-sm" style="width:110px"
                                       placeholder="رمز 6 أرقام" required>
                                <button class="btn btn-sm btn-success">قبول</button>
                            </form>

                            {{-- رفض --}}
                            <form class="d-inline" method="POST"
                                  action="{{ route('admin.requests.verify', $r->id) }}"
                                  onsubmit="return confirm('هل أنت متأكد من رفض الطلب؟');">
                                @csrf
                                <input type="hidden" name="action" value="reject">
                                <button class="btn btn-sm btn-danger">رفض</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="text-center text-muted">لا توجد طلبات.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-2">
        {{ $requests->links() }}
    </div>

</div>
@endif

@endsection
