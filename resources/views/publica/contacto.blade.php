@extends('layouts.publica')

@section('conteudo')
    <div class="max-w-3xl mx-auto bg-white rounded-2xl border border-stone-200/90 shadow-sm p-6 sm:p-8 space-y-6">
        <div class="space-y-2">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                Apoio ao cliente
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-stone-900">
                Fala com a equipa WildCamp
            </h1>
            <p class="text-stone-600">
                Precisas de ajuda a escolher equipamento de campismo, orientação ou sobrevivência? Entra em contacto connosco.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
            <div class="rounded-xl bg-stone-50 p-4 border border-stone-100">
                <p class="text-xs uppercase tracking-wider text-stone-400 font-semibold">E-mail</p>
                <p class="text-sm font-medium text-stone-800 mt-1">suporte@wildcamp.pt</p>
            </div>
            <div class="rounded-xl bg-stone-50 p-4 border border-stone-100">
                <p class="text-xs uppercase tracking-wider text-stone-400 font-semibold">Telefone</p>
                <p class="text-sm font-medium text-stone-800 mt-1">+351 291 000 000</p>
            </div>
            <div class="rounded-xl bg-stone-50 p-4 border border-stone-100">
                <p class="text-xs uppercase tracking-wider text-stone-400 font-semibold">Horário</p>
                <p class="text-sm font-medium text-stone-800 mt-1">Seg–Sex, 09:00–18:00</p>
            </div>
        </div>

        <div class="pt-2">
            <a href="{{ route('home') }}" class="inline-flex items-center px-5 py-2.5 rounded-xl bg-stone-900 hover:bg-stone-800 text-white text-sm font-medium transition-colors">
                ← Voltar ao catálogo
            </a>
        </div>
    </div>
@endsection
