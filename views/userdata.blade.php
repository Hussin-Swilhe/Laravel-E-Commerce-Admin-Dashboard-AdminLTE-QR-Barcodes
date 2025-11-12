{{-- resources/views/userdata.blade.php --}}
@extends('Layouts.master')
<div style="width: 100%; min-height: 100%; background-color: white;">

@section('content')
<div class="container " style="max-width: 520px; margin-top: 10%;margin-left: 25%;">

    {{-- رسائل النجاح/الأخطاء --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm ">
        <div class="card-body">
            <h4 class="mb-4">{{ __('strings.student_data') }}</h4>

            <form action="{{ route('userdata.store') }}" method="POST" id="userdataForm">
                @csrf

                {{-- نوع المتقدم --}}
                <div class="mb-3">
                    <label class="form-label d-block">{{ __('strings.applicant_type') }}</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio"
                               name="user_type" id="type_university" value="university"
                               {{ old('user_type','university') === 'university' ? 'checked' : '' }}>
                        <label class="form-check-label" for="type_university">{{ __('strings.university_student') }}</label>
                    </div>
                    <div class="form-check form-check-inline ms-3">
                        <input class="form-check-input" type="radio"
                               name="user_type" id="type_school" value="school"
                               {{ old('user_type') === 'school' ? 'checked' : '' }}>
                        <label class="form-check-label" for="type_school">{{ __('strings.school_student') }}</label>
                    </div>
                </div>

                <hr class="text-muted">

                {{-- ربط تلقائي بالفئة والمؤسسة إن وُجدت من الرابط --}}
                @if(!empty($category) && !empty($Customer))
                    <div class="mb-3">
                        <label class="form-label">{{ __('strings.selected_entity') }}</label>
                        <div class="p-3 border rounded bg-light">
                            <div>{{ __('strings.category') }}: <strong>{{ $category->name ?? ('#'.$category->id) }}</strong></div>
                            <div>{{ __('strings.institution') }}: <strong>{{ $Customer->name ?? ('#'.$Customer->id) }}</strong></div>
                        </div>
                    </div>
                    <input type="hidden" name="category_id" value="{{ $category->id }}">
                    <input type="hidden" name="Customer_id"  value="{{ $Customer->id }}">
                @else
                    {{-- إدخال يدوي عند فتح الصفحة مباشرة بدون IDs --}}
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('strings.category_id') }}</label>
                            <input type="number" class="form-control" name="category_id"
                                   value="{{ old('category_id', $categoryId ?? '') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('strings.customer_id') }}</label>
                            <input type="number" class="form-control" name="Customer_id"
                                   value="{{ old('Customer_id', $CustomerId ?? '') }}" required>
                        </div>
                    </div>
                @endif

                <hr class="text-muted">

                {{-- بيانات عامة --}}
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label">{{ __('strings.full_name') }}</label>
                        <input type="text" class="form-control" name="full_name"
                               value="{{ old('full_name') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('strings.age') }}</label>
                        <input type="number" class="form-control" name="age"
                               value="{{ old('age') }}" min="10" max="99" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('strings.phone_number') }}</label>
                        <input type="text" class="form-control" name="phone"
                               value="{{ old('phone') }}" required>
                    </div>
                </div>

                {{-- حقول طالب الجامعة --}}
                <div id="universityFields" class="mt-4">
                    <h6 class="text-muted mb-2">{{ __('strings.university_fields') }}</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('strings.grade_percentage') }}</label>
                            <input type="number" step="0.01" min="0" max="100"
                                   class="form-control" name="grade_percentage"
                                   value="{{ old('grade_percentage') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('strings.desired_major') }}</label>
                            <input type="text" class="form-control" name="desired_major"
                                   value="{{ old('desired_major') }}" placeholder="مثال: هندسة برمجيات">
                        </div>
                    </div>
                </div>

                {{-- حقول طالب المدرسة --}}
                <div id="schoolFields" class="mt-4" style="display:none;">
                    <h6 class="text-muted mb-2">{{ __('strings.school_fields') }}</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('strings.school_grade') }}</label>
                            <input type="text" class="form-control" name="school_grade"
                                   value="{{ old('school_grade') }}" placeholder="مثال: الأول الثانوي">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('strings.track_optional') }}</label>
                            <input type="text" class="form-control" name="desired_major"
                                   value="{{ old('desired_major') }}" placeholder="مثال: علمي / أدبي">
                        </div>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">{{ __('strings.submit_request') }}</button>
                    <button type="reset" class="btn btn-outline-secondary">{{ __('strings.reset') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
    const uniRadio = document.getElementById('type_university');
    const schRadio = document.getElementById('type_school');
    const uniFields = document.getElementById('universityFields');
    const schFields = document.getElementById('schoolFields');

    function toggleFields(){
        if (schRadio && schRadio.checked) {
            uniFields.style.display = 'none';
            schFields.style.display = '';
        } else {
            uniFields.style.display = '';
            schFields.style.display = 'none';
        }
    }
    [uniRadio, schRadio].forEach(el => el && el.addEventListener('change', toggleFields));
    toggleFields(); // init on load
})();
</script>
@endpush

<style>
.card{ border-radius:16px;
 }
</style>
