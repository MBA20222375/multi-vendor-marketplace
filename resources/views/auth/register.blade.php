@extends('layouts.app')

@section('title', 'حساب جديد — سوقنا')

@section('content')
    <div class="mx-auto max-w-lg">
        <div class="card p-6">
            <h1 class="text-2xl font-extrabold">إنشاء حساب</h1>
            <p class="mt-1 text-sm text-slate-500">اختر نوع الحساب ثم أكمل بياناتك.</p>

            <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <label class="cursor-pointer rounded-xl border p-3 text-center text-sm font-bold {{ $role->value === 'buyer' ? 'border-brand-400 bg-brand-50 text-brand-700' : 'border-ink-100' }}">
                        <input type="radio" name="role" value="buyer" class="sr-only" @checked($role->value === 'buyer')>
                        حساب مشتري
                    </label>
                    <label class="cursor-pointer rounded-xl border p-3 text-center text-sm font-bold {{ $role->value === 'seller' ? 'border-brand-400 bg-brand-50 text-brand-700' : 'border-ink-100' }}">
                        <input type="radio" name="role" value="seller" class="sr-only" @checked($role->value === 'seller')>
                        حساب بائع
                    </label>
                </div>

                <div>
                    <label class="label" for="name">الاسم بالكامل</label>
                    <input id="name" name="name" value="{{ old('name') }}" required class="field">
                    @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="email">البريد الإلكتروني</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required class="field" dir="ltr">
                        @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="label" for="phone">رقم الهاتف</label>
                        <input id="phone" name="phone" value="{{ old('phone') }}" required class="field" dir="ltr">
                        @error('phone') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="password">كلمة المرور</label>
                        <input id="password" name="password" type="password" required class="field" dir="ltr">
                        @error('password') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="label" for="password_confirmation">تأكيد كلمة المرور</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required class="field" dir="ltr">
                    </div>
                </div>

                <button type="submit" class="btn-primary w-full">إنشاء الحساب</button>
            </form>

            <p class="mt-5 text-center text-sm text-slate-500">
                لديك حساب بالفعل؟
                <a href="{{ route('login') }}" class="font-bold text-brand-700 hover:underline">دخول</a>
            </p>
        </div>
    </div>
@endsection
