@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
        <div class="space-y-8">
            <h1 class="text-2xl font-bold text-slate-900 border-b border-slate-200 pb-4">Ödeme Detayları</h1>
            
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <div class="flex justify-between">
                    <span class="text-slate-500">Mükellef:</span>
                    <span class="font-bold text-slate-900">{{ $debt->user->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Vergi Türü:</span>
                    <span class="font-bold text-slate-900">{{ $debt->taxType->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Vade Tarihi:</span>
                    <span class="font-bold text-slate-900">{{ $debt->due_date->format('d.m.Y') }}</span>
                </div>
                <div class="pt-4 border-t border-slate-100 flex justify-between items-center">
                    <span class="text-lg font-bold text-slate-900">Toplam Ödenecek:</span>
                    <span class="text-2xl font-extrabold text-indigo-600">{{ number_format($debt->amount, 2, ',', '.') }} ₺</span>
                </div>
            </div>

            <div class="bg-indigo-50 p-6 rounded-2xl flex items-start space-x-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-600 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-sm text-indigo-900 leading-relaxed">
                    Ödemeniz tamamlandıktan sonra bankanız tarafından SMS onay kodu istenebilir. İşlem sırasında sayfayı kapatmayınız.
                </p>
            </div>
        </div>

        <div>
            <div class="bg-white p-8 rounded-3xl shadow-2xl border border-slate-100">
                <h2 class="text-xl font-bold text-slate-900 mb-6 flex items-center space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                    <span>Kart Bilgileri</span>
                </h2>

                <form action="{{ route('payments.store') }}" method="POST" class="space-y-5">
                    @csrf
                    <input type="hidden" name="debt_id" value="{{ $debt->id }}">
                    
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2 tracking-wider">Kart Üzerindeki İsim</label>
                        <input type="text" name="card_name" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none transition uppercase">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2 tracking-wider">Kart Numarası</label>
                        <input type="text" name="card_number" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none transition tracking-widest" placeholder="0000 0000 0000 0000">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2 tracking-wider">Son Kullanma</label>
                            <input type="text" name="expiry" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none transition" placeholder="AA/YY">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2 tracking-wider">CVV</label>
                            <input type="text" name="cvv" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none transition" placeholder="***">
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-slate-900 text-white py-4 rounded-xl font-bold text-lg hover:bg-slate-800 transition shadow-lg mt-4">
                        {{ number_format($debt->amount, 2, ',', '.') }} ₺ Öde
                    </button>
                    
                    <div class="flex items-center justify-center space-x-4 mt-6 opacity-30">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" class="h-6" alt="Mastercard">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/5/5e/Visa_Inc._logo.svg" class="h-4" alt="Visa">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
