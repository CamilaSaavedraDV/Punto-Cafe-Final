<div id="modal-create">
    <div>
        <h2><i class="fa-solid fa-square-plus"></i>Agregar nuevo producto</h2>

        <form method="POST" action="{{ route('encargado.menu.store') }}">
            @csrf

            <div>
                <label for="nombre"><i class="fa-solid fa-tag"></i> Nombre</label>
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

                <label for="categoria"><i class="fa-solid fa-folder"></i>Categoría</label>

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

                <label for="descripcion"><i class="fa-solid fa-align-left"></i>Descripción</label>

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

                <label for="precio"><i class="fa-solid fa-dollar-sign"></i>Precio</label>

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
                <i class="fa-solid fa-check"></i>Crear
            </button>

        </form>

        <button onclick="cerrarModal('modal-create')">
            <i class="fa-solid fa-xmark"></i>Cerrar
        </button>

    </div>

</div>