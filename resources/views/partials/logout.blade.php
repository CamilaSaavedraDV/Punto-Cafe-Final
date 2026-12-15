<form method="POST" action="{{ route('logout') }}" class="form-logout">
    @csrf
    <button type="submit" class="btn-logout"><i class="fa-solid fa-right-from-bracket"></i> Salir</button>
</form>
