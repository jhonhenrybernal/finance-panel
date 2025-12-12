@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Detalle de cuenta</h1>
            <p class="mt-1 text-sm text-gray-500">
                Información de la cuenta y últimas transacciones.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('my.accounts.index') }}"
               class="inline-flex items-center rounded-xl bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-200 transition">
                Volver
            </a>

            <a href="{{ route('my.transactions.index') }}"
               class="inline-flex items-center rounded-xl bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800 transition">
                Ver transacciones
            </a>
        </div>
    </div>

    {{-- Card: Datos de la cuenta --}}
    <div class="mt-6 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-900">Cuenta #{{ $account->id }}</h2>

            <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                {{ strtoupper($account->account_type) }}
            </span>
        </div>

        <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-xl border border-gray-100 p-4">
                <dt class="text-xs font-medium text-gray-500">Número</dt>
                <dd class="mt-1 text-sm font-semibold text-gray-900 break-all">
                    {{ $account->account_number }}
                </dd>
            </div>

            <div class="rounded-xl border border-gray-100 p-4">
                <dt class="text-xs font-medium text-gray-500">Moneda</dt>
                <dd class="mt-1 text-sm font-semibold text-gray-900">
                    {{ $account->currency }}
                </dd>
            </div>

            <div class="rounded-xl border border-gray-100 p-4">
                <dt class="text-xs font-medium text-gray-500">Saldo</dt>
                <dd class="mt-1 text-sm font-semibold text-gray-900">
                    {{ number_format($account->balance, 2, ',', '.') }}
                </dd>
            </div>

            <div class="rounded-xl border border-gray-100 p-4">
                <dt class="text-xs font-medium text-gray-500">Usuario</dt>
                <dd class="mt-1 text-sm font-semibold text-gray-900">
                    #{{ $account->user_id }}
                </dd>
            </div>
        </dl>
    </div>

    {{-- Card: Transacciones --}}
    <div class="mt-6 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-900">Últimas transacciones</h2>
            <span class="text-sm text-gray-500">{{ $transactions->count() }} registros</span>
        </div>

        @if($transactions->isEmpty())
            <div class="mt-4 rounded-xl border border-dashed border-gray-200 p-6 text-center">
                <p class="text-sm text-gray-600">No hay transacciones para mostrar en esta cuenta.</p>
            </div>
        @else
            <div class="mt-4 overflow-hidden rounded-xl border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Fecha</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Descripción</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Categoría</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Dirección</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Monto</th>
                        </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 bg-white">
                        @foreach($transactions as $t)
                            @php
                                $isCredit = strtolower((string)$t->direction) === 'credit';
                            @endphp
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3 text-sm text-gray-700">
                                    {{ \Illuminate\Support\Carbon::parse($t->posted_at)->format('Y-m-d H:i') }}
                                </td>

                                <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                    {{ $t->description }}
                                </td>

                                <td class="px-4 py-3 text-sm text-gray-700">
                                    <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                                        {{ $t->category }}
                                    </span>
                                </td>

                                <td class="px-4 py-3 text-sm">
                                    <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold
                                        {{ $isCredit ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                        {{ strtoupper($t->direction) }}
                                    </span>
                                </td>

                                <td class="px-4 py-3 text-right text-sm font-semibold {{ $isCredit ? 'text-emerald-700' : 'text-gray-900' }}">
                                    {{ number_format($t->amount, 2, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <p class="mt-3 text-xs text-gray-500">
                Mostrando máximo 200 transacciones recientes (ordenadas por fecha).
            </p>
        @endif
    </div>
</div>
@endsection
