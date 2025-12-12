@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-3">Cuenta #{{ $account->id }}</h1>

    <div class="card p-3 mb-4">
        <div><strong>Número:</strong> {{ $account->account_number }}</div>
        <div><strong>Tipo:</strong> {{ $account->account_type }}</div>
        <div><strong>Moneda:</strong> {{ $account->currency }}</div>
        <div><strong>Saldo:</strong> {{ number_format($account->balance, 2, ',', '.') }}</div>
    </div>

    <h2 class="mb-2">Transacciones (últimas 200)</h2>

    @if($transactions->isEmpty())
        <p>No hay transacciones para mostrar.</p>
    @else
        <table class="table table-striped table-bordered">
            <thead>
            <tr>
                <th>Fecha</th>
                <th>Descripción</th>
                <th>Categoría</th>
                <th>Dirección</th>
                <th>Monto</th>
            </tr>
            </thead>
            <tbody>
            @foreach($transactions as $t)
                <tr>
                    <td>{{ $t->posted_at }}</td>
                    <td>{{ $t->description }}</td>
                    <td>{{ $t->category }}</td>
                    <td>{{ $t->direction }}</td>
                    <td>{{ number_format($t->amount, 2, ',', '.') }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
