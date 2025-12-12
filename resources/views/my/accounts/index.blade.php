@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Mis cuentas</h1>
            <p class="mt-1 text-sm text-gray-500">Consulta todas tus cuentas y entra al detalle.</p>
        </div>

        <a href="{{ route('my.account.show') }}"
           class="inline-flex items-center rounded-xl bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800 transition">
            Volver a mi cuenta
        </a>
    </div>

    <div class="mt-6 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-900">Listado</h2>
            <span class="text-sm text-gray-500">{{ $accounts->count() }} cuentas</span>
        </div>

        @if($accounts->isEmpty())
            <div class="mt-4 rounded-xl border border-dashed border-gray-200 p-6 text-center">
                <p class="text-sm text-gray-600">No hay cuentas registradas para mostrar.</p>
            </div>
        @else
            <div class="mt-4 overflow-hidden rounded-xl border border-gray-100">
                <div class="overflow-x-auto">
                    <table id="accounts-table" class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">ID</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Número</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tipo</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Moneda</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Saldo</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Acción</th>
                        </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 bg-white">
                        @foreach($accounts as $a)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $a->id }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700">{{ $a->account_number }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700">{{ strtoupper($a->account_type) }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700">{{ $a->currency }}</td>
                                <td class="px-4 py-3 text-sm font-semibold text-gray-900 text-right">
                                    {{ number_format($a->balance, 2, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('my.accounts.show', $a) }}"
                                       class="inline-flex items-center rounded-xl bg-gray-900 px-3 py-2 text-xs font-semibold text-white hover:bg-gray-800 transition">
                                        Ver cuenta
                                    </a>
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
            new DataTable('#accounts-table', {
                pageLength: 10,
            });
        });
    </script>
@endpush
