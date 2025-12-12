@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Mis transacciones</h1>
            <p class="mt-1 text-sm text-gray-500">Historial de movimientos de tus cuentas.</p>
        </div>

        <a href="{{ route('my.accounts.index') }}"
           class="inline-flex items-center rounded-xl bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800 transition">
            Ver mis cuentas
        </a>
    </div>

    <div class="mt-6 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-900">Listado</h2>
            <span class="text-sm text-gray-500">{{ $transactions->count() }} transacciones</span>
        </div>

        @if($transactions->isEmpty())
            <div class="mt-4 rounded-xl border border-dashed border-gray-200 p-6 text-center">
                <p class="text-sm text-gray-600">No hay transacciones para mostrar.</p>
            </div>
        @else
            <div class="mt-4 overflow-hidden rounded-xl border border-gray-100">
                <div class="overflow-x-auto">
                    <table id="tx-table" class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Fecha</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Cuenta</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Descripción</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Categoría</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Dirección</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Monto</th>
                        </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 bg-white">
                        @foreach($transactions as $t)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3 text-sm text-gray-700">
                                    {{ \Illuminate\Support\Carbon::parse($t->posted_at)->format('Y-m-d H:i') }}
                                </td>

                                <td class="px-4 py-3 text-sm text-gray-700">
                                    {{ $t->account_id }}
                                </td>

                                <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                    {{ $t->description }}
                                </td>

                                <td class="px-4 py-3 text-sm text-gray-700">
                                    <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                                        {{ $t->category }}
                                    </span>
                                </td>

                                <td class="px-4 py-3 text-sm text-gray-700">
                                    @php
                                        $isCredit = strtolower((string)$t->direction) === 'credit';
                                    @endphp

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
        @endif
    </div>
</div>
@endsection

@push('scripts')
    {{-- DataTables (CDN) --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.min.css">
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>

    <script>
        $(function () {
            new DataTable('#tx-table', {
                pageLength: 25,
                order: [[0, 'desc']],
            });
        });
    </script>
@endpush
