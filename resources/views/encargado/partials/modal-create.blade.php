<div id="modal-create" class="modal-overlay">
    <div class="modal">
        <h2 class="modal-titulo"><i class="fa-solid fa-square-plus"></i> Agregar nuevo producto</h2>

        <form method="POST" action="{{ route('encargado.menu.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="modal-group">
                <label class="modal-label" for="nombre"><i class="fa-solid fa-tag"></i> Nombre</label>
                <input class="modal-input" id="nombre" type="text" name="nombre" maxlength="100" value="{{ old('nombre') }}" required>
                @error('nombre') <span>* {{ $message }}</span> @enderror
            </div>

            <div class="modal-group">
                <label class="modal-label" for="categoria_id"><i class="fa-solid fa-folder"></i> Categoría</label>
                <select class="modal-input" id="categoria_id" name="categoria_id" required>
                    <option value="" disabled @selected(! old('categoria_id'))>Seleccioná una categoría</option>
                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria->id }}" @selected((string) old('categoria_id') === (string) $categoria->id)>{{ $categoria->nombre }}</option>
                    @endforeach
                </select>
                @error('categoria_id') <span>* {{ $message }}</span> @enderror
            </div>

            <div class="modal-group">
                <label class="modal-label" for="descripcion"><i class="fa-solid fa-align-left"></i> Descripción</label>
                <input class="modal-input" id="descripcion" type="text" name="descripcion" maxlength="255" value="{{ old('descripcion') }}" required>
                @error('descripcion') <span>* {{ $message }}</span> @enderror
            </div>

            <div class="modal-group">
                <label class="modal-label" for="precio"><i class="fa-solid fa-dollar-sign"></i> Precio</label>
                <input class="modal-input" id="precio" type="number" name="precio" min="0" step="1" value="{{ old('precio') }}" required>
                @error('precio') <span>* {{ $message }}</span> @enderror
            </div>

            <div class="modal-group">
                <label class="modal-label" for="stock"><i class="fa-solid fa-boxes-stacked"></i> Stock inicial</label>
                <input class="modal-input" id="stock" type="number" name="stock" min="0" step="1" value="{{ old('stock', 0) }}" required>
                @error('stock') <span>* {{ $message }}</span> @enderror
            </div>

            <div class="modal-group">
                <label class="modal-label" for="imagen"><i class="fa-solid fa-image"></i> Imagen (opcional)</label>
                <input class="modal-input" id="imagen" type="file" name="imagen" accept="image/png,image/jpeg,image/webp">
                @error('imagen') <span>* {{ $message }}</span> @enderror
            </div>

            <button class="modal-btn enc-btn-actualizar" type="submit"><i class="fa-solid fa-check"></i> Crear</button>
        </form>

        <button class="modal-cerrar" type="button" aria-label="Cerrar" onclick="cerrarModal('modal-create')"><i class="fa-solid fa-xmark"></i></button>
    </div>
</div>
