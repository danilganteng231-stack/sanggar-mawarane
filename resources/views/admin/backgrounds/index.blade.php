<form action="/admin/setting/beranda"
method="POST"
enctype="multipart/form-data">

    @csrf

    <input type="file" name="background">

    <button type="submit">

        Simpan

    </button>

</form>