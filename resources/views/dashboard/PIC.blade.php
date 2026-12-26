<h1>Dashboard PIC</h1>
<p>Selamat datang di halaman PIC.</p>
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Logout</button>
</form>