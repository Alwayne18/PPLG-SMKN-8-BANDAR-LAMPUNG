<form action="prose_register.php" method="POST">
    <input name="nama" class="form-control mb-2" placeholder="Nama Lengkap">
    <input name="username" class="form-control mb-2" placeholder="Username">
    <input name="email" class="form-control mb-2" placeholder="Email">
    <input name="password" class="form-control mb-2" placeholder="Password">
    <select name="role" class="form-control mb-2">
        <option value="petugas">Petugas</option>
        <option value="peminjam">Peminjam</option>
    </select>
    <button class="btn btn-success w-100">Register</button>
</form>