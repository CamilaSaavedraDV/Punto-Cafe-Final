<div id="modal-edit" class="modal-overlay">
    <div class="modal">
        <h2 class="modal-titulo"><i class="fa-solid fa-pen-to-square"></i> Actualizar producto</h2>

        <form id="form-edit-menu" method="POST" enctype="multipart/form-data" action="{{ route('encargado.menu.update', '__PRODUCT_ID__') }}">
            @csrf
            @method('PUT')

            <div class="modal-group">
            <label class="modal-label" for="producto">Producto</label>
            <select class="modal-input" id="producto" name="producto_id" onchange="actualizarActionForm(this.value)" required>
                <option value="">Elegí un producto</option>
                @foreach ($productos as $producto)
                    <option value="{{ $producto->id }}"
                        data-categoria="{{ $producto->categoria_id }}"
                        data-nombre="{{ $producto->nombre }}"
                        data-descripcion="{{ $producto->descripcion }}"
                        data-precio="{{ $producto->precio }}"
                        data-stock="{{ $producto->stock }}"
                        data-activo="{{ (int) $producto->activo }}"
                        @selected((string) old('producto_id') === (string) $producto->id)>
                        {{ $producto->nombre }}
                    </option>
                @endforeach
            </select>
            </div>

            <div class="modal-group">
                <label class="modal-label" for="categoria-editar">Categoría</label>
                <select class="modal-input" id="categoria-editar" name="categoria_id">
                    <option value="">Mantener categoría actual</option>
                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                    @endforeach
                </select>
                @error('categoria_id') <span>* {{ $message }}</span> @enderror
            </div>

            <div class="modal-group">
                <label class="modal-label" for="nombre-editar">Nombre</label>
                <input class="modal-input" id="nombre-editar" type="text" name="nombre" maxlength="100" value="{{ old('nombre') }}" placeholder="Dejar vacío para conservar">
                @error('nombre') <span>* {{ $message }}</span> @enderror
            </div>

            <div class="modal-group">
                <label class="modal-label" for="descripcion-editar">Descripción</label>
                <input class="modal-input" id="descripcion-editar" type="text" name="descripcion" maxlength="255" value="{{ old('descripcion') }}" placeholder="Dejar vacío para conservar">
                @error('descripcion') <span>* {{ $message }}</span> @enderror
            </div>

            <div class="modal-group">
                <label class="modal-label" for="precio-editar">Precio</label>
                <input class="modal-input" id="precio-editar" type="number" name="precio" min="0" step="1" value="{{ old('precio') }}" placeholder="Dejar vacío para conservar">
                @error('precio') <span>* {{ $message }}</span> @enderror
            </div>

            <div class="modal-group">
                <label class="modal-label" for="stock-editar">Stock</label>
                <input class="modal-input" id="stock-editar" type="number" name="stock" min="0" step="1" value="{{ old('stock') }}" placeholder="Dejar vacío para conservar">
                @error('stock') <span>* {{ $message }}</span> @enderror
            </div>

            <div class="modal-group">
                <label class="modal-label" for="imagen-editar">Cambiar imagen (opcional)</label>
                <input class="modal-input" id="imagen-editar" type="file" name="imagen" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                <small>JPG, PNG o WEBP. Máximo 2 MB. Si no elegís una imagen, se conserva la actual.</small>
                @error('imagen') <span>* {{ $message }}</span> @enderror
            </div>

            <div class="modal-group">
                <label class="modal-label" for="activo-editar">Disponibilidad en el menú</label>
                <select class="modal-input" id="activo-editar" name="activo">
                    <option value="">Mantener estado actual</option>
                    <option value="1">Activo</option>
                    <option value="0">Retirado</option>
                </select>
            </div>

            <button class="modal-btn enc-btn-actualizar" id="guardar-producto" type="submit" disabled><i class="fa-solid fa-floppy-disk"></i> Guardar cambios</button>
        </form>

        <form id="form-delete-menu" method="POST" action="{{ route('encargado.menu.destroy', '__PRODUCT_ID__') }}" onsubmit="return confirm('¿Eliminar o retirar este producto? Si tiene pedidos asociados, se conservará en el historial.');">
            @csrf
            @method('DELETE')
            <button class="enc-btn-actualizar" id="retirar-producto" type="submit" disabled><i class="fa-solid fa-trash"></i> Retirar producto</button>
        </form>

        <button class="modal-cerrar" type="button" aria-label="Cerrar" onclick="cerrarModal('modal-edit')"><i class="fa-solid fa-xmark"></i></button>
    </div>
</div>

<script>
function actualizarActionForm(id, cargarDatos = true) {
    if (!id) {
        document.getElementById('guardar-producto').disabled = true;
        document.getElementById('retirar-producto').disabled = true;
        return;
    }

    const updateUrl = "{{ route('encargado.menu.update', '__PRODUCT_ID__') }}".replace('__PRODUCT_ID__', id);
    const deleteUrl = "{{ route('encargado.menu.destroy', '__PRODUCT_ID__') }}".replace('__PRODUCT_ID__', id);
    const option = document.querySelector(`#producto option[value="${id}"]`);
    document.getElementById('form-edit-menu').action = updateUrl;
    document.getElementById('form-delete-menu').action = deleteUrl;
    if (cargarDatos) {
        document.getElementById('categoria-editar').value = option.dataset.categoria || '';
        document.getElementById('nombre-editar').value = option.dataset.nombre;
        document.getElementById('descripcion-editar').value = option.dataset.descripcion || '';
        document.getElementById('precio-editar').value = option.dataset.precio;
        document.getElementById('stock-editar').value = option.dataset.stock;
        document.getElementById('activo-editar').value = '';
    }
    document.getElementById('guardar-producto').disabled = false;
    document.getElementById('retirar-producto').disabled = false;
}

const productoSeleccionado = document.getElementById('producto');
if (productoSeleccionado.value) actualizarActionForm(productoSeleccionado.value, @json(old('producto_id') === null));
</script>

