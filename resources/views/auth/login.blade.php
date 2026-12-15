@extends('layouts.app')

@section('title', 'تسجيل الدخول — سوقنا')

@section('content')
    <div class="mx-auto max-w-md">
        <div class="card p-6">
            <h1 class="text-2xl font-extrabold">تسجيل الدخول</h1>
            <p class="mt-1 text-sm text-slate-500">ادخل إلى حسابك للمتابعة.</p>

            <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="label" for="email">البريد الإلكتروني</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="field" dir="ltr">
                    @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label" for="password">كلمة المرور</label>
                    <input id="password" name="password" type="password" required class="field" dir="ltr">
                    @error('password') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-ink-100 text-brand-600">
                    تذكرني
                </label>
                <button type="submit" class="btn-primary w-full">دخول</button>
            </form>

            <p class="mt-5 text-center text-sm text-slate-500">
                ليس لديك حساب؟
                <a href="{{ route('register') }}" class="font-bold text-brand-700 hover:underline">أنشئ حسابًا</a>
            </p>
        </div>

        <div class="card mt-4 p-4 text-xs leading-6 text-slate-500">
            حسابات تجريبية (كلمة المرور: password):<br>
            <span dir="ltr">admin@souqna.test</span> · <span dir="ltr">seller@souqna.test</span> · <span dir="ltr">buyer@souqna.test</span>
        </div>
    </div>
@endsection
