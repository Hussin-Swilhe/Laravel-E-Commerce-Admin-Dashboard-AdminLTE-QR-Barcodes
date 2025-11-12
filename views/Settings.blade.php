@extends('Layouts.master')

<div class="justify-content-center align-items-center" style="width: 100%; height: 100%; background-color: wheat;">

@section('content')
    <div class="container" style="margin-top: 5%; margin-left: 5%;height: 50%;width: 45%; float: left;">

        {{-- العنوان + اختيار اللغة --}}
        <div class="mb-4">
            <h4 class="mb-3">Change Language</h4>
            <form action="{{ route('changeLang') }}" method="post" class="language-form">
                @csrf
                <div class="input-group">
                    <span class="input-group-text bg-primary text-white">
                        🌐
                    </span>
                    <select name="locale" onchange="this.form.submit()" class="form-select">
                        <option value="en" {{ session('locale') == 'en' ? 'selected' : '' }}>English</option>
                        <option value="ar" {{ session('locale') == 'ar' ? 'selected' : '' }}>العربية</option>
                    </select>
                </div>
            </form>
        </div>

        {{-- feedback --}}
        <div class="mb-4">
            <h4 class="mb-2">Feedback</h4>
            <input type="text" name="feedback" class="form-control" placeholder="اكتب ملاحظتك هنا...">
        </div>

    </div>

    {{-- قسم الحول --}}
    <div class="container" style="margin-top: 120px;">
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-body p-5" style="background: linear-gradient(135deg, #fdfdfd, #f7f3ec);">
                <h2 class="text-center mb-4" style="color: #d35400; font-weight: bold;">
                    حول منصة <span style="color:#2980b9;">سجّلني</span>
                </h2>
                <p class="text-right" style="line-height: 2; font-size: 1.1rem; color:#333;">
                    منصة <strong>سجّلني</strong> هي منصة إلكترونية حديثة تهدف إلى تسهيل وتنظيم عمليات التسجيل للجامعات والمدارس
                    والمؤسسات التعليمية بطريقة مبتكرة وذكية. جاءت فكرة المنصة استجابةً للحاجة المتزايدة إلى حلول تقنية تساعد على
                    أتمتة إجراءات التسجيل، وتمنح الإدارات التعليمية أداة عملية لإدارة بيانات الطلاب والمنتسبين بسهولة وأمان.
                </p>

            </div>
        </div>
    </div>

</div>
@endsection
