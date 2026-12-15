@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/mesas.css') }}">
@endpush

@section('content')
<nav class="navbar">
    <div class="logo">
        <i class="fa-solid fa-mug-hot"></i>
        <span>PUNTO CAFÉ</span>
    </div>

    <div class="navbar-center">
        <a href="{{ route('recepcion.index') }}" class="nav-link active">Pedidos</a>
        <a href="{{ route('recepcion.pedidos.create') }}" class="nav-link">Nuevo pedido</a>
    </div>

    <div class="navbar-right">
        <div class="user-info">
            <div class="user-avatar"><i class="fa-solid fa-circle-user fa-lg"></i></div>
            <div class="user-text">
                <span class="user-name">Hola, {{ $usuarioLogueado['nombre'] ?? 'Recepción' }}</span>
                <span class="user-role">{{ $usuarioLogueado['rol'] ?? 'RECEPCIONISTA' }}</span>
            </div>
        </div>
        @include('partials.logout')
    </div>
</nav>

<main class="page">
    <section class="panel">

        <header class="panel-header">
            <span class="panel-icon"><i class="fa-solid fa-receipt fa-2xl"></i></span>

            <div>
                <h1 class="panel-title">Pedidos</h1>
                <p class="panel-subtitle">Seguí y actualizá el estado de todos los pedidos.</p>
            </div>
        </header>

        <div class="orders-list">
            @forelse ($pedidos as $pedido)
                <article class="order-card">
                    <div class="order-top">
                        <div>
                            <h2 class="order-title">Pedido #{{ $pedido->id }}</h2>
                            <span class="order-meta">
                                <i class="fa-solid fa-chair"></i>
                                @if ($pedido->pedidoMesa?->mesa)
                                    Mesa {{ $pedido->pedidoMesa->mesa->numero }}
                                @else
                                    {{ $pedido->origen === 'cliente' ? 'Retiro en local' : 'Mostrador' }}
                                @endif
                                @if ($pedido->usuario)
                                    · {{ $pedido->usuario->nombre }}
                                @endif
                            </span>
                        </div>

                        <div class="order-right">
                            <span class="order-time"><i class="fa-regular fa-clock"></i> Hace {{ $pedido->created_at->diffForHumans(null, true) }}</span>

                            <span class="tag {{ match($pedido->estado) {
                                'en_preparacion' => 'tag-prep',
                                'disponible'     => 'tag-available',
                                'entregado'      => 'tag-delivered',
                                'cancelado'      => 'tag-cancelled',
                                default          => 'tag-pending'
                            } }}">{{ ucfirst(str_replace('_', ' ', $pedido->estado)) }}</span>
                        </div>
                    </div>

                    <ul class="order-items">
                        @foreach ($pedido->detalles as $detalle)
                            <li>{{ $detalle->producto->nombre ?? 'Producto eliminado' }} x{{ $detalle->cantidad }}</li>
                        @endforeach
                    </ul>

                    <div class="order-bottom">
                        <span class="order-price">${{ number_format($pedido->total, 0, ',', '.') }}</span>

                        <form method="POST" action="{{ route('pedidos.update-status', $pedido->id) }}" class="order-actions">
                            @csrf
                            @method('PATCH')
                            @php
                                $transiciones = [
                                    'pendiente' => ['en_preparacion', 'cancelado'],
                                    'en_preparacion' => ['disponible', 'cancelado'],
                                    'disponible' => ['entregado', 'cancelado'],
                                    'entregado' => [],
                                    'cancelado' => [],
                                ];
                            @endphp
                            <select name="estado">
                                @foreach (array_merge([$pedido->estado], $transiciones[$pedido->estado] ?? []) as $estado)
                                    <option value="{{ $estado }}" @selected($pedido->estado === $estado)>
                                        {{ ucfirst(str_replace('_', ' ', $estado)) }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn-outline">Actualizar</button>
                        </form>
                    </div>
                </article>
            @empty
                <p class="panel-subtitle"><i class="fa-solid fa-circle-info"></i> Todavía no hay pedidos.</p>
            @endforelse
        </div>

        {{ $pedidos->links() }}

    </section>
</main>
@endsection
