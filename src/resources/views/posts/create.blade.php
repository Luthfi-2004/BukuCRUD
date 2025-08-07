<h1>Buat Post Baru</h1>

<form action="/post" method="POST">
    @csrf
    <label>Judul:</label><br>
    <input type="text" name="title"><br><br>

    <label>Konten:</label><br>
    <textarea name="content"></textarea><br><br>

    <button type="submit">Simpan</button>
</form>
