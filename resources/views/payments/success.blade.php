@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-12">
    <div class="bg-white rounded-3xl shadow-2xl border border-slate-100 overflow-hidden text-center">
        <div class="bg-emerald-500 py-12">
            <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4 border-2 border-white/30">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-white uppercase tracking-tight">ÖDEME BAŞARILI</h1>
            <p class="text-emerald-50/80 mt-2 font-medium">İşleminiz güvenle tamamlanmıştır.</p>
        </div>

        <div class="p-8 space-y-6">
            <div class="grid grid-cols-2 gap-4 text-left">
                <div class="space-y-1">
                    <span class="text-xs font-bold text-slate-400 uppercase">Referans No</span>
                    <p class="font-bold text-slate-900">{{ $payment->transaction_id }}</p>
                </div>
                <div class="space-y-1">
                    <span class="text-xs font-bold text-slate-400 uppercase">İşlem Tarihi</span>
                    <p class="font-bold text-slate-900">{{ $payment->created_at->format('d.m.Y H:i') }}</p>
                </div>
                <div class="space-y-1">
                    <span class="text-xs font-bold text-slate-400 uppercase">Mükellef</span>
                    <p class="font-bold text-slate-900">{{ $payment->debt->user->name }}</p>
                </div>
                <div class="space-y-1">
                    <span class="text-xs font-bold text-slate-400 uppercase">Vergi Türü</span>
                    <p class="font-bold text-slate-900">{{ $payment->debt->taxType->name }}</p>
                </div>
            </div>

            <div class="border-t border-dashed border-slate-200 pt-6">
                <div class="flex justify-between items-center bg-slate-50 p-4 rounded-xl">
                    <span class="font-bold text-slate-500">Ödenen Tutar:</span>
                    <span class="text-3xl font-extrabold text-slate-900">{{ number_format($payment->amount, 2, ',', '.') }} ₺</span>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row gap-4">
                <button onclick="window.print()" class="flex-1 bg-white border border-slate-200 text-slate-700 py-3 rounded-xl font-bold hover:bg-slate-50 transition flex items-center justify-center space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Makbuz Yazdır</span>
                </button>
                <a href="{{ route('home') }}" class="flex-1 bg-indigo-600 text-white py-3 rounded-xl font-bold hover:bg-indigo-700 transition flex items-center justify-center space-x-2">
                    <span>Ana Sayfaya Dön</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
