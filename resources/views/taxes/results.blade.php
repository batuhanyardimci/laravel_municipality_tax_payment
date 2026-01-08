@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 pb-6 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Mükellef Bilgileri</h1>
            <p class="text-slate-500 mt-1 uppercase tracking-wider text-sm font-semibold">{{ $user->name }} - {{ $user->tax_number }}</p>
        </div>
        <div class="mt-4 md:mt-0">
            <a href="{{ route('home') }}" class="text-indigo-600 font-semibold hover:underline flex items-center space-x-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Yeni Sorgulama</span>
            </a>
        </div>
    </div>

    @if($debts->isEmpty())
        <div class="bg-emerald-50 border border-emerald-100 p-12 rounded-2xl text-center">
            <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h2 class="text-xl font-bold text-emerald-900">Borcunuz Bulunmamaktadır</h2>
            <p class="text-emerald-700 mt-2">Sistemde adınıza kayıtlı herhangi bir ödenmemiş borç kaydı rastlanmadı.</p>
        </div>
    @else
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Vergi Türü</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Son Ödeme Tarihi</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Tutar</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">İşlem</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($debts as $debt)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-900">{{ $debt->taxType->name }}</div>
                            <div class="text-xs text-slate-500">{{ $debt->taxType->code }}</div>
                        </td>
                        <td class="px-6 py-4 text-slate-700 font-medium">
                            {{ $debt->due_date->format('d.m.Y') }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-lg font-bold text-slate-900">{{ number_format($debt->amount, 2, ',', '.') }} ₺</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('payments.checkout', $debt->id) }}" class="inline-flex items-center space-x-2 bg-indigo-600 text-white px-5 py-2.5 rounded-lg font-bold hover:bg-indigo-700 transition">
                                <span>Öde</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="bg-slate-50 px-6 py-4 border-t border-slate-200 flex justify-between items-center">
                <span class="text-slate-600 font-medium">Toplam Tahakkuk:</span>
                <span class="text-2xl font-extrabold text-indigo-600">{{ number_format($debts->sum('amount'), 2, ',', '.') }} ₺</span>
            </div>
        </div>
    @endif
</div>
@endsection
