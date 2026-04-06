@extends('dashboard/main')

@section('container')
@include('dashboard/templates/header')
@include('dashboard/templates/sidebar')

<main id="main" class="main">

    <div class="pagetitle">
        <h1>Pertanyaan yang Sering Diajukan (FAQ)</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Beranda</a></li>
                <li class="breadcrumb-item active">FAQ</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section faq">
        <div class="row">

            <!-- Kolom Kiri -->
            <div class="col-lg-6">
                <div class="card basic">
                    <div class="card-body">
                        <h5 class="card-title">Pertanyaan Umum</h5>

                        <div>
                            <h6>1. Apa itu website ini?</h6>
                            <p>Website ini adalah platform pencari kerja yang membantu Anda menemukan lowongan pekerjaan sesuai dengan keahlian, lokasi, dan minat Anda.</p>
                        </div>

                        <div class="pt-2">
                            <h6>2. Apakah saya perlu membuat akun?</h6>
                            <p>Ya, Anda perlu membuat akun untuk melamar pekerjaan, menyimpan lowongan favorit, dan mengelola profil Anda.</p>
                        </div>

                        <div class="pt-2">
                            <h6>3. Apakah layanan ini gratis?</h6>
                            <p>Ya, seluruh layanan pencarian kerja di website ini dapat digunakan secara gratis oleh pencari kerja.</p>
                        </div>

                        <div class="pt-2">
                            <h6>4. Bagaimana cara melamar pekerjaan?</h6>
                            <p>Anda cukup memilih lowongan yang tersedia, lalu klik tombol "Lamar" dan ikuti instruksi yang diberikan.</p>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Kolom Kanan -->
            <div class="col-lg-6">

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Informasi Lanjutan</h5>

                        <div class="accordion accordion-flush" id="faq-group-2">

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" data-bs-target="#faq1" type="button" data-bs-toggle="collapse">
                                        Bagaimana cara memperbarui profil saya?
                                    </button>
                                </h2>
                                <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faq-group-2">
                                    <div class="accordion-body">
                                        Masuk ke akun Anda, lalu buka menu profil dan lakukan perubahan pada data diri, pengalaman kerja, atau CV Anda.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" data-bs-target="#faq2" type="button" data-bs-toggle="collapse">
                                        Apakah saya bisa melamar lebih dari satu pekerjaan?
                                    </button>
                                </h2>
                                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faq-group-2">
                                    <div class="accordion-body">
                                        Tentu saja, Anda dapat melamar ke beberapa lowongan pekerjaan sekaligus sesuai dengan kualifikasi Anda.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" data-bs-target="#faq3" type="button" data-bs-toggle="collapse">
                                        Bagaimana cara mengetahui status lamaran saya?
                                    </button>
                                </h2>
                                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faq-group-2">
                                    <div class="accordion-body">
                                        Anda dapat melihat status lamaran pada dashboard akun Anda di bagian "Lamaran Saya".
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" data-bs-target="#faq4" type="button" data-bs-toggle="collapse">
                                        Apakah data saya aman?
                                    </button>
                                </h2>
                                <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faq-group-2">
                                    <div class="accordion-body">
                                        Kami menjaga keamanan data Anda dengan sistem perlindungan yang baik dan tidak membagikan informasi tanpa izin Anda.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" data-bs-target="#faq5" type="button" data-bs-toggle="collapse">
                                        Bagaimana jika saya lupa password?
                                    </button>
                                </h2>
                                <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faq-group-2">
                                    <div class="accordion-body">
                                        Gunakan fitur "Lupa Password" pada halaman login untuk mengatur ulang kata sandi Anda melalui email.
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

            </div>

        </div>
    </section>

</main><!-- End #main -->

@include('dashboard/templates/footer')
@endsection
