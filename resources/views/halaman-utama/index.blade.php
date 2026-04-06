@extends('halaman-utama/main')

@section('content')
@include('halaman-utama/templates/header')

<section id="hero-fullscreen" class="hero-fullscreen d-flex align-items-center" style="border-bottom-left-radius:200px;border-bottom-right-radius:200px;">
    <div class="container d-flex flex-column align-items-center position-relative" data-aos="zoom-out">
        <h2 class="text-white font-weight-bold" >Portal Lowongan Pekerjaan  Sumbar </h2>
        <p class="text-white">Temukan Pekerjaan, Perusahaan & Peluang Karir Di Lingkungan Provinsi Sumatera Barat</p>
        <div class="d-flex search">
            {{-- <a href="https://www.youtube.com/watch?v=LXb3EKWsInQ" class="glightbox btn-watch-video d-flex align-items-center"><i class="bi bi-play-circle"></i><span>Watch Video</span></a> --}}
            <div>
                {{-- <form action="" method="post">
                    <input type="text" name="email" placeholder="Cari Lowongan Pekerjaan"><input type="submit" value="Cari">
                </form> --}}
                <div class="s003 z-9999999">
                    <form action="/search-job" method="GET">
                      @csrf
                      <div class="inner-form">
                        <div class="input-field first-wrap">
                          <div class="input-select">
                            <select data-trigger="" name="bidang">
                              <option value="">Semua type</option>
                              <option value="Programmer">Programmer</option>
                              <option value="Desainer">Desainer</option>
                              <option value="Jasa">Jasa</option>
                              <option value="Operator">Operator</option>
                              <option value="Teknisi">Teknisi</option>
                              <option value="Pendidik">Pendidik</option>
                              <option value="Pegawai">Pegawai</option>
                              <option value="Supir">Supir</option>
                              <option value="Animator">Animator</option>
                              <option value="Apoteker">Apoteker</option>
                              <option value="Lainnya">Lainnya</option>
                            </select>
                          </div>
                        </div>
                        <div class="input-field second-wrap">
                          <input id="search" type="text" name="judul" placeholder="Cari lowongan pekerjaan.." />
                        </div>
                        <div class="input-field third-wrap">
                          <button class="btn-search" type="submit">
                            <svg class="svg-inline--fa fa-search fa-w-16" aria-hidden="true" data-prefix="fas" data-icon="search" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                              <path fill="currentColor" d="M505 442.7L405.3 343c-4.5-4.5-10.6-7-17-7H372c27.6-35.3 44-79.7 44-128C416 93.1 322.9 0 208 0S0 93.1 0 208s93.1 208 208 208c48.3 0 92.7-16.4 128-44v16.3c0 6.4 2.5 12.5 7 17l99.7 99.7c9.4 9.4 24.6 9.4 33.9 0l28.3-28.3c9.4-9.4 9.4-24.6.1-34zM208 336c-70.7 0-128-57.2-128-128 0-70.7 57.2-128 128-128 70.7 0 128 57.2 128 128 0 70.7-57.2 128-128 128z"></path>
                            </svg>
                          </button>
                        </div>
                      </div>
                    </form>
                  </div>
            </div>
        </div>
    </div>
</section>

<main id="main">
    <!-- ======= Featured Services Section ======= -->
      <section id="blog-posts" class="blog-posts section">
        <div class="container">
          <div class="section-header">
            <h3 class="lowongan text-info"> Statistik Terkini</h3>
            <hr class="mx-auto" style="border-top: 3px solid #8c8b8b; width:30%; align:center;" />
            <p> Statistik Data Terbaru <span class="text-info"> Portal  Lowongan Pekerjaan Sumbar </span> Hari Ini</p>
          </div>

           <div class="row gy-4">
                <div class="col-md-3">

                    <div class="card bg-white border-0" style="width: 18rem; height:20rem;">
                      <div class="card-body text-center">
                        <div class="icon"><i class="bi bi-people icon text-primary" style="font-size:70px;"></i></div>
                        <h4 class="text-primary">Jumlah Data Pengunjung</h4>
                        <p> Total Pengunjung</p>
                        <h4> {{ number_format($statistik['jumlah_pengunjung'], 0, ',', '.') }}</h4>
                        <p> Orang </p>
                      </div>
                    </div>

                </div>

                <div class="col-md-3">

                    <div class="card bg-white border-0" style="width: 18rem; height:20rem;">
                      <div class="card-body text-center">
                        <div class="icon"><i class="bi bi-person-check icon text-primary" style="font-size:70px;"></i></div>
                        <h4 class="text-primary">Jumlah Pelamar Kerja Terdaftar</h4>
                        <p> Total Pelamar</p>
                        <h4> {{ number_format($statistik['jumlah_pelamar'], 0, ',', '.') }}</h4>
                        <p> Orang </p>
                      </div>
                    </div>

                </div>

                <div class="col-md-3">

                    <div class="card bg-white border-0" style="width: 18rem; height:20rem;">
                      <div class="card-body text-center">
                        <div class="icon"><i class="bi bi-clipboard2-check icon text-primary" style="font-size:70px;"></i></div>
                        <h4 class="text-primary">Jumlah Perusahaan Terdaftar</h4>
                        <p> Total Perusahaan</p>
                        <h4> {{ number_format($statistik['jumlah_perusahaan'], 0, ',', '.') }}</h4>
                        <p> Unit </p>
                      </div>
                    </div>

                </div>

                <div class="col-md-3">

                    <div class="card bg-white border-0" style="width: 18rem; height:20rem;">
                      <div class="card-body text-center">
                        <div class="icon"><i class="bi bi-clipboard2-data icon text-primary" style="font-size:70px;"></i></div>
                        <h4 class="text-primary">Jumlah Lowongan Tersedia</h4>
                        <p> Total Lowongan</p>
                        <h4> {{ number_format($statistik['jumlah_lowongan'], 0, ',', '.') }}</h4>
                        <p> Lowongan </p>
                      </div>
                    </div>

                </div>

          </div>


        </div>
     </section>
    <!-- ======= Featured Services Section ======= -->
    <!-- ======= Featured Services Section ======= -->
    <section id="featured-services" class="featured-services" style="background-color:#F3FDFF;">
        <div class="container">
          <div class="section-header">
            <h3 class="lowongan text-center mx-auto" >Daftar Lowongan Pekerjaan</h3>
            <hr class="mx-auto" style="border-top: 3px solid #8c8b8b; width:35%; align:center;" />
            <p>Temukan Informasi Lowongan Pekerjaan dan Peluang Karir disini</p>
          </div>

          <form action="/search-job" method="GET" class="form-inline mb-5">
                      @csrf

                      <div class="row g-3 align-items-center">
                        <div class="col-4">
                          <input type="text" name="lokasi"  class="form-control" placeholder="Lokasi" style="padding-top:10px;padding-bottom:10px;" />
                        </div>
                        <div class="col-4">
                          <select data-trigger="" name="bidang" style="width:90%;">
                              <option value="">Semua type</option>
                              <option value="Programmer">Programmer</option>
                              <option value="Desainer">Desainer</option>
                              <option value="Jasa">Jasa</option>
                              <option value="Operator">Operator</option>
                              <option value="Teknisi">Teknisi</option>
                              <option value="Pendidik">Pendidik</option>
                              <option value="Pegawai">Pegawai</option>
                              <option value="Supir">Supir</option>
                              <option value="Animator">Animator</option>
                              <option value="Apoteker">Apoteker</option>
                              <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-auto">
                          <button type="submit" class="btn btn-primary" style="padding-top:10px;padding-bottom:10px;" > Cari</button>
                        </div>
                      </div>
                    </form>

            <div class="row gy-4">
              @foreach ($data as $item)
                <div class="col-xl-4 col-md-6 d-flex" data-aos="zoom-out">
                    <div class="service-item position-relative">
                        <div class="icon">
                          <img class="rounded" width="100%" src="
                          {{
                            file_exists(public_path('storage/informasi-lowongan/'.$item->foto_lowongan))
                            ? Storage::url('public/informasi-lowongan/'.$item->foto_lowongan)
                            : Storage::url('public/informasi-lowongan/default/default.jpg')
                          }}
                          " alt="">
                        </div>
                        <h4><a href="/detail-informasi-lowongan/{{$item->id_informasi_lowongan}}" class="stretched-link">{{$item->judul_lowongan}}</a></h4>
                          <div class="icon badge text-bg-primary">
                            {{-- <i class="bi bi-briefcase"></i> --}}
                            {{$item->user->name}}
                          </div>
                          <div class="icon-lokasi">
                            <i class="bi bi-geo-alt"></i>
                            {{mb_strimwidth($item->lokasi, 0, 42, "...");}}
                          </div>
                          <div class="icon-tanggal">
                            <i class="bi bi-clock"></i>
                            {{date('h/m/Y', strtotime($item->tgl_buka))}}  s/d {{date('h/m/Y', strtotime($item->tgl_tutup))}}
                          </div>
                          <div class="gaji">
                            Estimasi gaji : Rp. {{$item->salary}}
                          </div>
                          @if($item->verifikasi == 1)
                          <div class="verifikasi badge text-bg-success">
                            <i class="bi bi-check-circle"></i>
                            Terverifikasi Disnaker
                          </div>
                          @elseif($item->verifikasi == 2)
                          <div class="verifikasi badge text-bg-danger">
                            {{-- <i class="bi bi-x-circle"></i>
                            Tidak disetujui --}}
                          </div>
                          @else
                           <div class="verifikasi badge text-bg-warning">
                              <i class="bi bi-arrow-counterclockwise"></i>
                              Belum diverifikasi
                            </div>
                          @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section><!-- End Featured Services Section -->
</main>

@include('halaman-utama/templates/footer')
@endsection
