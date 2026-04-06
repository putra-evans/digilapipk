<style>
    .modal-content {
        border-radius: 12px;
    }

    .modal-header {
        background: #f8f9fa;
        border-bottom: 1px solid #eee;
    }

    .modal-footer {
        background: #f8f9fa;
    }

    .form-control {
        border-radius: 8px;
        padding: 10px 14px;
        border: 1px solid #dcdcdc;
    }

    .form-control:focus {
        border-color: #4CAF50;
        box-shadow: 0 0 0 0.15rem rgba(76, 175, 80, 0.25);
    }

    .form-control::placeholder {
        color: #a0aec0;
        font-size: 14px;
        opacity: 1;
        transition: 0.2s;
    }

    .form-control:focus::placeholder {
        color: #cbd5e0;
    }
    #preview-foto{
        object-fit:cover;
        border:1px solid #ddd;
        padding:4px;
    }

</style>
<div class="modal fade" id="Lowongan" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Tambah data Lowongan Kerja</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="row g-3" action="{{ Route('lowongan.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="container-fluid">
                        <div class="row g-3">
                            <input type="hidden" name="pemberi_id" value="{{Auth::user()->id_user}}">
                            <!-- LOWONGAN -->
                            <div class="col-md-6">
                                <label class="form-label">Lowongan</label>
                                <input type="text" name="informasi"
                                    class="form-control @error('informasi') is-invalid @enderror"
                                    value="{{old('informasi')}}" placeholder="Inputkan judul lowongan...">
                                @error('informasi')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <!-- PERUSAHAAN -->
                            <div class="col-md-6">
                                <label class="form-label">Nama Perusahaan</label>
                                <input type="text" name="perusahaan"
                                    class="form-control @error('perusahaan') is-invalid @enderror"
                                    value="{{old('perusahaan')}}" placeholder="Inputkan nama perusahaan">
                                @error('perusahaan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <!-- SALARY -->
                            <div class="col-md-6">
                                <label class="form-label">Salary</label>
                                <input type="text" name="salary"
                                    class="form-control @error('salary') is-invalid @enderror" value="{{old('salary')}}"
                                    placeholder="Contoh: Rp.2jt - Rp.4jta">
                                    @error('salary')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Bidang Lowongan</label>

                                <select name="bidang"
                                    class="form-select @error('bidang') is-invalid @enderror">

                                    <option value="">Pilih Bidang</option>

                                    <option value="Programmer" {{ old('bidang') == 'Programmer' ? 'selected' : '' }}>Programmer</option>
                                    <option value="Desainer" {{ old('bidang') == 'Desainer' ? 'selected' : '' }}>Desainer</option>
                                    <option value="Jasa" {{ old('bidang') == 'Jasa' ? 'selected' : '' }}>Jasa</option>
                                    <option value="Operator" {{ old('bidang') == 'Operator' ? 'selected' : '' }}>Operator</option>
                                    <option value="Teknisi" {{ old('bidang') == 'Teknisi' ? 'selected' : '' }}>Teknisi</option>
                                    <option value="Pendidik" {{ old('bidang') == 'Pendidik' ? 'selected' : '' }}>Pendidik</option>
                                    <option value="Pegawai" {{ old('bidang') == 'Pegawai' ? 'selected' : '' }}>Pegawai</option>
                                    <option value="Supir" {{ old('bidang') == 'Supir' ? 'selected' : '' }}>Supir</option>
                                    <option value="Animator" {{ old('bidang') == 'Animator' ? 'selected' : '' }}>Animator</option>
                                    <option value="Apoteker" {{ old('bidang') == 'Apoteker' ? 'selected' : '' }}>Apoteker</option>
                                    <option value="Lainnya" {{ old('bidang') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>

                                </select>

                                @error('bidang')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- JURUSAN -->
                            <div class="col-md-6">
                                <label class="form-label">Jurusan</label>

                                <input type="text"
                                    name="jurusan"
                                    class="form-control @error('jurusan') is-invalid @enderror"
                                    value="{{ old('jurusan') }}"
                                    placeholder="Contoh: S1 Ekonomi, S1 Sistem Informasi">

                                @error('jurusan')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <!-- JENIS LOWONGAN -->
                            <div class="col-md-6">
                                <label class="form-label">Jenis Lowongan</label>

                                <select name="jenis_lowongan"
                                    class="form-select @error('jenis_lowongan') is-invalid @enderror">

                                    <option value="">Pilih Jenis</option>

                                    <option value="Full Time"
                                        {{ old('jenis_lowongan') == 'Full Time' ? 'selected' : '' }}>
                                        Full Time
                                    </option>

                                    <option value="Part Time"
                                        {{ old('jenis_lowongan') == 'Part Time' ? 'selected' : '' }}>
                                        Part Time
                                    </option>

                                </select>

                                @error('jenis_lowongan')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <!-- KETERAMPILAN -->
                            <div class="col-md-6">
                                <label class="form-label">Keterampilan</label>

                                <textarea
                                    name="keterampilan"
                                    class="form-control @error('keterampilan') is-invalid @enderror"
                                    rows="3"
                                    placeholder="Contoh: Microsoft Office, Public Speaking, Leadership"
                                >{{ old('keterampilan') }}</textarea>

                                @error('keterampilan')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>


                            <!-- PENGALAMAN -->
                            <div class="col-md-6">
                                <label class="form-label">Pengalaman</label>

                                <textarea
                                    name="pengalaman"
                                    class="form-control @error('pengalaman') is-invalid @enderror"
                                    rows="3"
                                    placeholder="Contoh: 2 tahun sebagai Web Developer di PT ABC"
                                >{{ old('pengalaman') }}</textarea>

                                @error('pengalaman')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <!-- PENDIDIKAN -->
                            <div class="col-md-6">
                                <label class="form-label">Pendidikan</label>

                                <select name="pendidikan"
                                    class="form-select @error('pendidikan') is-invalid @enderror">

                                    <option value="" disabled {{ old('pendidikan') == '' ? 'selected' : '' }}>
                                        Pilih Pendidikan
                                    </option>

                                    <option value="SMA/SMK"
                                        {{ old('pendidikan') == 'SMA/SMK' ? 'selected' : '' }}>
                                        SMA / SMK
                                    </option>

                                    <option value="D1"
                                        {{ old('pendidikan') == 'D1' ? 'selected' : '' }}>
                                        D1
                                    </option>

                                    <option value="D2"
                                        {{ old('pendidikan') == 'D2' ? 'selected' : '' }}>
                                        D2
                                    </option>

                                    <option value="D3"
                                        {{ old('pendidikan') == 'D3' ? 'selected' : '' }}>
                                        D3
                                    </option>

                                    <option value="D4"
                                        {{ old('pendidikan') == 'D4' ? 'selected' : '' }}>
                                        D4
                                    </option>

                                    <option value="S1"
                                        {{ old('pendidikan') == 'S1' ? 'selected' : '' }}>
                                        S1
                                    </option>

                                    <option value="S2"
                                        {{ old('pendidikan') == 'S2' ? 'selected' : '' }}>
                                        S2
                                    </option>

                                    <option value="S3"
                                        {{ old('pendidikan') == 'S3' ? 'selected' : '' }}>
                                        S3
                                    </option>

                                </select>

                                @error('pendidikan')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- JENIS KELAMIN -->
                            <div class="col-md-6">
                                <label class="form-label">Jenis Kelamin</label>

                                <select name="jenis_kelamin"
                                    class="form-select @error('jenis_kelamin') is-invalid @enderror">

                                    <option value="" disabled {{ old('jenis_kelamin') == '' ? 'selected' : '' }}>
                                        Pilih Jenis Kelamin
                                    </option>

                                    <option value="Laki-laki"
                                        {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>
                                        Laki-laki
                                    </option>

                                    <option value="Perempuan"
                                        {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>
                                        Perempuan
                                    </option>

                                    <option value="Laki-laki/Perempuan"
                                        {{ old('jenis_kelamin') == 'Laki-laki/Perempuan' ? 'selected' : '' }}>
                                        Laki-laki / Perempuan
                                    </option>

                                </select>

                                @error('jenis_kelamin')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- TGL BUKA -->
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Dibuka</label>

                                <input
                                    type="date"
                                    name="tgl_buka"
                                    class="form-control @error('tgl_buka') is-invalid @enderror"
                                    value="{{ old('tgl_buka') }}"
                                >

                                @error('tgl_buka')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>


                            <!-- TGL TUTUP -->
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Tutup</label>

                                <input
                                    type="date"
                                    name="tgl_tutup"
                                    class="form-control @error('tgl_tutup') is-invalid @enderror"
                                    value="{{ old('tgl_tutup') }}"
                                >

                                @error('tgl_tutup')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- LOKASI -->
                            <div class="col-md-6">
                                <label class="form-label">Lokasi</label>

                                <textarea
                                    name="lokasi"
                                    class="form-control @error('lokasi') is-invalid @enderror"
                                    rows="3"
                                    placeholder="Contoh: Jl. Sudirman No.10, Padang, Sumatera Barat"
                                >{{ old('lokasi') }}</textarea>

                                @error('lokasi')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- FOTO -->
                            <div class="col-md-6">
                                <label class="form-label">Foto</label>

                                <input
                                    type="file"
                                    name="foto"
                                    class="form-control @error('foto') is-invalid @enderror"
                                    accept="image/png, image/jpeg, image/jpg"
                                    onchange="previewFoto(event)"
                                >

                                <small class="text-muted">Max 3MB (jpg, png)</small>

                                @error('foto')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <!-- preview -->
                                <div class="mt-2">
                                    <img id="preview-foto"
                                        src="#"
                                        alt="Preview Foto"
                                        style="display:none; max-height:120px; border-radius:6px;">
                                </div>
                            </div>

                            <!-- DESKRIPSI -->
                            <div class="col-md-12">
                                <label class="form-label">Deskripsi Lowongan</label>

                                <textarea
                                    name="deskripsi"
                                    class="form-control @error('deskripsi') is-invalid @enderror"
                                    rows="3"
                                    placeholder="Contoh: Bertanggung jawab mengembangkan dan memelihara aplikasi perusahaan."
                                >{{ old('deskripsi') }}</textarea>

                                @error('deskripsi')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>


                        </div>
                    </div>

            </div>
            <div class="modal-footer">

                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Batal
                </button>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Lowongan
                </button>

            </div>
            </form>
        </div>
    </div>
</div>
@push('js')
@if ($errors->any())
<script>
    $(document).ready(function () {
        $('#Lowongan').modal('show');
    });

    function previewFoto(event)
    {
        const input = event.target;

        if(input.files && input.files[0])
        {
            if(input.files[0].size > 3145728){
                alert("Ukuran gambar maksimal 3MB");
                input.value = "";
                return;
            }

            const preview = document.getElementById('preview-foto');
            const reader = new FileReader();

            reader.onload = function(e){
                preview.src = e.target.result;
                preview.style.display = "block";
            }

            reader.readAsDataURL(input.files[0]);
        }
    }

</script>
@endif
@endpush
