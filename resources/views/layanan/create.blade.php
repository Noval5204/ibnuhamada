@extends('layouts.app')

@section('title', 'Tambah Data Pengurus')

@section('content')

<style>
.glass-form {
    max-width: 700px;
    margin: auto;
    padding: 40px;
    border-radius: 28px;
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(212, 175, 55, 0.25);
    backdrop-filter: blur(18px);
    box-shadow:
        0 15px 40px rgba(0, 0, 0, 0.45),
        inset 0 1px 0 rgba(255, 255, 255, 0.08);
}

.form-group {
    margin-bottom: 22px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #d4af37;
    font-weight: 600;
}

.form-control {
    width: 100%;
    padding: 14px 16px;
    border-radius: 12px;
    border: 1px solid rgba(255, 255, 255, 0.1);
    background: rgba(0, 0, 0, 0.25);
    color: white;
    outline: none;
    transition: .3s;
    box-sizing: border-box;
}

.form-control:focus {
    border-color: #d4af37;
    box-shadow: 0 0 15px rgba(212, 175, 55, .2);
}

textarea.form-control {
    resize: vertical;
    min-height: 120px;
}

.avatar-box {
    text-align: center;
    margin-bottom: 25px;
}

.avatar-preview {
    width: 140px;
    height: 140px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #d4af37;
    background: rgba(255, 255, 255, .05);
    margin-bottom: 15px;
}

.upload-btn {
    display: inline-block;
    padding: 12px 20px;
    background: rgba(212, 175, 55, .15);
    border: 1px solid rgba(212, 175, 55, .3);
    color: #d4af37;
    border-radius: 12px;
    cursor: pointer;
    transition: .3s;
}

.upload-btn:hover {
    background: rgba(212, 175, 55, .25);
}

.btn-save {
    width: 100%;
    padding: 15px;
    border: none;
    border-radius: 14px;
    font-weight: bold;
    font-size: 15px;
    cursor: pointer;
    background: linear-gradient(135deg, #fff2a3, #d4af37);
    color: #000;
    margin-top: 15px;
}

.btn-back {
    display: block;
    text-align: center;
    margin-top: 15px;
    color: rgba(255, 255, 255, .6);
    text-decoration: none;
}

.error-box {
    background: rgba(255, 0, 0, .1);
    border: 1px solid rgba(255, 0, 0, .2);
    color: #ffb4b4;
    padding: 15px;
    border-radius: 12px;
    margin-bottom: 25px;
}
</style>

<div style="padding:25px;">

    <h2 style="text-align:center;color:#d4af37;margin-bottom:30px;">
        👤 Tambah Data Pengurus
    </h2>

    <div class="glass-form">

        @if ($errors->any())
        <div class="error-box">
            @foreach ($errors->all() as $error)
            <div>• {{ $error }}</div>
            @endforeach
        </div>
        @endif

        <form action="{{ route('layanan.store') }}" method="POST" enctype="multipart/form-data">

            @csrf

            <div class="avatar-box">

                <img id="previewAvatar" src="https://cdn-icons-png.flaticon.com/512/149/149071.png"
                    class="avatar-preview">

                <br>

                <label class="upload-btn">
                    📷 Pilih Foto Pengurus
                    <input type="file" name="avatar" id="avatar" accept="image/*" hidden>
                </label>

            </div>

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
            </div>

            <div class="form-group">
                <label>Jabatan</label>
                <input type="text" name="jabatan" class="form-control" value="{{ old('jabatan') }}" required>
            </div>

            <div class="form-group">
                <label>Nomor HP / WhatsApp</label>
                <input type="text" name="nomor_hp" class="form-control" value="{{ old('nomor_hp') }}" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label>Profil Singkat</label>
                <textarea name="profil_singkat" class="form-control" required>{{ old('profil_singkat') }}</textarea>
            </div>

            <button type="submit" class="btn-save">
                💾 Simpan Data Pengurus
            </button>

            <a href="{{ route('layanan.index') }}" class="btn-back">
                ← Kembali ke Halaman Layanan
            </a>

        </form>

    </div>
    ```

</div>

<script>
document.getElementById('avatar').addEventListener('change', function(e) {

    const file = e.target.files[0];

    if (file) {

        const reader = new FileReader();

        reader.onload = function(event) {
            document.getElementById('previewAvatar').src = event.target.result;
        }

        reader.readAsDataURL(file);
    }
});
</script>

@endsection