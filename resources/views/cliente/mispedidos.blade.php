<header>
    <div>
        <div>
            <a>
                <!-- Icono marca -->
                <span>PUNTO CAFÉ</span>
            </a>
        </div>

        <nav>
            <a href="{{ route('cliente.index') }}">Productos</a>
            <a href="{{ route('cliente.mispedidos') }}">Mis pedidos</a>
            <a href="{{ route('cliente.reportes') }}">Reportes</a>
        </nav>

        <div>
            <div>
                <!-- Icono estado -->
                <span>Abierto ahora</span>

            </div>

            <div>
                <a href="{{ route('cliente.carrito') }}">
                    <!-- Icono carrito -->
                </a>
            </div>

            <div>
                <!-- Icono usuario -->

                <div>
                    <span>Hola, {{ $usuarioLogueado['nombre'] ?? 'Usuario' }}</span>
                    <span>{{ $usuarioLogueado['rol'] ?? 'CLIENTE' }}

                    <!-- Icono desplegable -->
                </div>

            </div>

        </div>
    </div>
</header>

<main>
    <div>
        <section>

            <div>
                <!-- Icono pedidos -->

                <div>

                    <h1> Mis pedidos</h1>
                    <p>Seguí el estado de tus pedidos</p>

                </div>
            </div>

            <div>

                <button>Todos <span>2</span></button>
                <button>Pendientes <span>1</span></button>
                <button>En preparación <span>0</span></button>
                <button>Disponibles <span>0</span></button>
                <button>Entregados <span>1</span></button>
                <button>Cancelados <span>0</span></button>

            </div>


            <div>
                <article>
                    <div>

                        <div>
                            <h2>Pedido #21</h2>
                            <span>Pendiente</span>
                        </div>

                        <div>
                            <span>$27.000</span>
                            <span>3 productos</span>
                        </div>

                    </div>

                    <div>
                        <p><!-- Icono ubicación -->
                            Consumo en local - Mesa 5
                        </p>

                        <p><!-- Icono reloj -->
                            Hace 3 min
                        </p>

                    </div>

                    <div>

                        <span><!-- Icono advertencia -->
                            Disponible cuando esté entregado
                        </span>

                        <div>

                            <button>Ver detalle</button>

                            <button disabled>
                                <!-- Icono repetir -->
                                Comprar de nuevo
                            </button>

                        </div>

                    </div>

                </article>

            
                <article>
                    <div>
                        
                        <div>
                            <h2>Pedido #13</h2>
                            <span>Entregado</span>
                        </div>

                        <div>
                            <span>$16.000</span>
                            <span>2 productos</span>
                        </div>

                    </div>

                    <div>
                        <p><!-- Icono retiro -->
                            Retiro en local
                        </p>

                        <p><!-- Icono reloj -->
                            Hace 3 días
                        </p>

                    </div>

                    <div>
                        <div>

                            <button> Ver detalle</button>

                            <button>
                                <!-- Icono repetir -->
                                Comprar de nuevo
                            </button>

                        </div>

                    </div>

                </article>

            </div>

        
            <div> 
                <a href="{{ route('cliente.index') }}">
                    <button>Seguir comprando</button>
                </a>
            </div>

        </section>

        <aside>
            <div>
                <!-- Icono pedidos -->

                <h2>
                    Tenés 3 pedidos realizados
                </h2>

                <p>
                    <!-- Icono reloj -->
                    Última actualización: hace 1 min
                </p>

                <button onclick="window.location.reload();">
                    Refrescar pedidos
                </button>


            </div>

            <div>
                <!-- Icono cocinero -->
                <h3>Te avisaremos cuando tu pedido esté listo para retirar</h3>
                <p>Presentá tu número de pedido en caja para retirarlo. ¡Gracias!</p>

            </div>

        </aside>
    </div>
</main>