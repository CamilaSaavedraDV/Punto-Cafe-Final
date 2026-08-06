<div id="modal-edit">
    <div>
        <h2>Actualizar menú</h2>

        <form method="POST" action="{{ route('encargado.menu.update', 0) }}">
            @csrf
            @method('PUT')

            <div>

                <label for="producto">Producto</label>

                <select id="producto" name="producto_id" onchange="actualizarActionForm(this.value)">
                    <option value="" disabled selected>Elegí un producto</option>
                    @foreach ($menu ?? [] as $categoria => $data)
                        <optgroup label="{{ $categoria }}">
                            @foreach ($data['productos'] as => $p)
                                <option value="{{ $p['id'] ?? $loop->index }}">
                                    {{ $p['nombre'] }}
                                </option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>

            <div>

                <label for="nuevo_nombre">Nuevo nombre</label>

                <input
                    id="nuevo_nombre"
                    type="text"
                    name="nuevo_nombre"
                    placeholder="Dejar vacío para no cambiar"
                >

            </div>

            <div>

                <label for="nueva_descripcion">Nueva descripción</label>

                <input
                    id="nueva_descripcion"
                    type="text"
                    name="nueva_descripcion"
                    placeholder="Dejar vacío para no cambiar"
                >

            </div>

            <div>

                <label for="nuevo_precio">Nuevo precio</label>

                <input
                    id="nuevo_precio"
                    type="number"
                    name="nuevo_precio"
                    placeholder="Dejar vacío para no cambiar"
                >

            </div>

            <button type="submit">
                Guardar cambios
            </button>

        </form>

        <button onclick="cerrarModal('modal-edit')">
            Cerrar
        </button>

    </div>

</div>

<script>
function actualizarActionForm(id) {

    if (!id) return;
    const form = document.getElementById('form-edit-menu');
    let urlBase = "{{ route('encargado.menu.update', ':id') }}";
    form.action = urlBase.replace(':id', id);
}
</script>