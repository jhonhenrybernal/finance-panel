@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Mi cuenta</h1>
            <p class="mt-1 text-sm text-gray-500">
                Resumen de tu perfil y acceso rápido a tus cuentas.
            </p>
        </div>
    </div>

    {{-- Card: datos del usuario --}}
    <div class="mt-6 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-900">Datos del usuario</h2>

            <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                ID: {{ $user->id }}
            </span>
        </div>

        <dl class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="rounded-xl border border-gray-100 p-4">
                <dt class="text-xs font-medium text-gray-500">Nombre</dt>
                <dd class="mt-1 text-sm font-semibold text-gray-900">{{ $user->name }}</dd>
            </div>

            <div class="rounded-xl border border-gray-100 p-4">
                <dt class="text-xs font-medium text-gray-500">Email</dt>
                <dd class="mt-1 text-sm font-semibold text-gray-900 break-all">{{ $user->email }}</dd>
            </div>

            <div class="rounded-xl border border-gray-100 p-4">
                <dt class="text-xs font-medium text-gray-500">Estado</dt>
                <dd class="mt-1 text-sm font-semibold text-gray-900">Activo</dd>
            </div>
        </dl>
    </div>

    {{-- Card: cuentas --}}
    <div class="mt-6 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-900">Mis cuentas</h2>
            <span class="text-sm text-gray-500">{{ $accounts->count() }} cuentas</span>
        </div>

        @if($accounts->isEmpty())
            <div class="mt-4 rounded-xl border border-dashed border-gray-200 p-6 text-center">
                <p class="text-sm text-gray-600">Aún no tienes cuentas registradas.</p>
            </div>
        @else
            <div class="mt-4 overflow-hidden rounded-xl border border-gray-100">
                <ul class="divide-y divide-gray-100">
                    @foreach($accounts as $acc)
                        <li>
                            <a
                                href="{{ route('my.accounts.show', $acc) }}"
                                class="flex items-center justify-between gap-4 px-4 py-4 hover:bg-gray-50 transition"
                            >
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-gray-900">
                                        {{ strtoupper($acc->account_type) }}
                                        <span class="text-gray-400 font-normal">•</span>
                                        <span class="font-medium text-gray-700">{{ $acc->account_number }}</span>
                                    </p>
                                    <p class="mt-1 text-xs text-gray-500">
                                        Moneda: {{ $acc->currency }}
                                    </p>
                                </div>

                                <div class="flex items-center gap-3">
                                    <div class="text-right">
                                        <p class="text-sm font-semibold text-gray-900">
                                            {{ number_format($acc->balance, 2, ',', '.') }}
                                        </p>
                                        <p class="text-xs text-gray-500">Saldo</p>
                                    </div>

                                    <span class="inline-flex items-center rounded-lg bg-gray-900 px-3 py-2 text-xs font-semibold text-white">
                                        Ver
                                    </span>
                                </div>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</div>
@endsection
