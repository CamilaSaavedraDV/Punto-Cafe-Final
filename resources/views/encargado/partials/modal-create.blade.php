<div id="modal-create">
    <div>
        <h2>Agregar nuevo producto</h2>

        <form method="POST" action="{{ route('encargado.menu.store') }}">
            @csrf

            <div>
                <label for="nombre">Nombre</label>
                <input
                    id="nombre"
                    type="text"
                    name="nombre"
                    placeholder="Ingrese el nombre"
                    value="{{ old('nombre') }}"
                >
                @error('nombre')
                    <span>* {{ $message }}</span>
                @enderror
            </div>

            <div>

                <label for="categoria">Categoría</label>

                <select id="categoria" name="categoria">
                    <option value="" disabled selected>Seleccioná una categoría</option>
                    <option value="Dulces" @selected(old('categoria') === 'Dulces')>Dulces</option>
                    <option value="Salados" @selected(old('categoria') === 'Salados')>Salados</option>
                    <option value="Bebidas" @selected(old('categoria') === 'Bebidas')>Bebidas</option>
                </select>
                @error('categoria')
                    <span>* {{ $message }}</span>
                @enderror
            </div>

            <div>

                <label for="descripcion">Descripción</label>

                <input
                    id="descripcion"
                    type="text"
                    name="descripcion"
                    placeholder="Ingrese la descripción"
                value="{{ old('descripcion') }}"
                >
                @error('descripcion')
                    <span>* {{ $message }}</span>
                @enderror

            </div>

            <div>

                <label for="precio">Precio</label>

                <input
                    id="precio"
                    type="number"
                    name="precio"
                    placeholder="Ingrese el precio"
                value="{{ old('precio') }}"
                >
                @error('precio')
                    <span>* {{ $message }}</span>
                @enderror

            </div>

            <button type="submit">
                Crear
            </button>

        </form>

        <button onclick="cerrarModal('modal-create')">
            Cerrar
        </button>

    </div>

</div>