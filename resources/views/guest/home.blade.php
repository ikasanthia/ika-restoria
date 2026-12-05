@extends('layouts.guest.app')

@section('content')

    <!-- Hero Start -->
    <div class="container-xxl py-5 bg-dark hero-header mb-5" id="home">
        <div class="container my-5 py-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 text-center text-lg-start">
                    <h1 class="display-3 text-white animated slideInLeft">Nikmati Hidangan<br>Lezat Kami</h1>
                    <p class="text-white animated slideInLeft mb-4 pb-2">Selamat datang di Restoria - Cafe & Resto! Kami menyajikan berbagai pilihan kuliner istimewa dengan bahan segar berkualitas tinggi dan cita rasa terbaik untuk menemani momen berharga Anda.</p>
                    <a href="menu" class="btn btn-primary py-sm-3 px-sm-5 me-3 animated slideInLeft">Our Menu</a>
                </div>
                <div class="col-lg-6 text-center text-lg-end overflow-hidden">
                    <img class="img-fluid" src="{{ asset('assets-guest/img/hero.png') }}" alt="Hero Restoria">
                </div>
            </div>
        </div>
    </div>
    <!-- Hero End -->

    <!-- Service Start -->
    <div class="container-xxl py-5" id="service">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item rounded pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-user-tie text-primary mb-4"></i>
                            <h5>Koki Profesional</h5>
                            <p>Hidangan disiapkan langsung oleh koki berpengalaman untuk menjamin cita rasa terbaik di setiap piringnya.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item rounded pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-utensils text-primary mb-4"></i>
                            <h5>Makanan Berkualitas</h5>
                            <p>Menggunakan bahan-bahan segar pilihan dan higienis demi menyajikan kualitas kuliner terbaik bagi Anda.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item rounded pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-cart-plus text-primary mb-4"></i>
                            <h5>Pemesanan Online</h5>
                            <p>Pesan menu favorit dan reservasi meja secara praktis melalui sistem online sebelum kedatangan Anda.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.7s">
                    <div class="service-item rounded pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-headset text-primary mb-4"></i>
                            <h5>Layanan 24/7</h5>
                            <p>Sistem reservasi dan layanan bantuan pelanggan kami siap melayani Anda kapan saja selama 24 jam.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Service End -->

    <!-- About Start -->
    <div class="container-xxl py-5" id="about">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-6 text-start">
                            <img class="img-fluid rounded w-100 wow zoomIn" data-wow-delay="0.1s" src="{{ asset('assets-guest/img/about-1.jpg') }}">
                        </div>
                        <div class="col-6 text-start">
                            <img class="img-fluid rounded w-75 wow zoomIn" data-wow-delay="0.3s" src="{{ asset('assets-guest/img/about-2.jpg') }}" style="margin-top: 25%;">
                        </div>
                        <div class="col-6 text-end">
                            <img class="img-fluid rounded w-75 wow zoomIn" data-wow-delay="0.5s" src="{{ asset('assets-guest/img/about-3.jpg') }}">
                        </div>
                        <div class="col-6 text-end">
                            <img class="img-fluid rounded w-100 wow zoomIn" data-wow-delay="0.7s" src="{{ asset('assets-guest/img/about-4.jpg') }}">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <h5 class="section-title ff-secondary text-start text-primary fw-normal">Tentang Kami</h5>
                    <h1 class="mb-4">Selamat Datang di <i class="fa fa-utensils text-primary me-2"></i>Restoria</h1>
                    <p class="mb-4">Restoria - Cafe & Resto menghadirkan perpaduan sempurna antara kehangatan suasana cafe dan kelezatan hidangan restoran berkualitas. Kami berkomitmen untuk menyajikan makanan dan minuman terbaik yang dibuat dari bahan-bahan segar pilihan.</p>
                    <p class="mb-4">Ditemani dengan pelayanan yang ramah dan suasana yang nyaman, Restoria menjadi tempat yang tepat untuk berkumpul bersama keluarga, bersantai dengan teman, maupun menikmati momen berharga Anda setiap hari.</p>
                    <div class="row g-4 mb-4">
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center border-start border-5 border-primary px-3">
                                <h1 class="flex-shrink-0 display-5 text-primary mb-0" data-toggle="counter-up">5</h1>
                                <div class="ps-4">
                                    <p class="mb-0">Tahun</p>
                                    <h6 class="text-uppercase mb-0">Pengalaman</h6>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center border-start border-5 border-primary px-3">
                                <h1 class="flex-shrink-0 display-5 text-primary mb-0" data-toggle="counter-up">15</h1>
                                <div class="ps-4">
                                    <p class="mb-0">Koki & Barista</p>
                                    <h6 class="text-uppercase mb-0">Profesional</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn btn-primary py-3 px-5 mt-2" href="">Selengkapnya</a>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->

    <!-- Menu Start -->
    <div class="container-xxl py-5" id="menu">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h5 class="section-title ff-secondary text-center text-primary fw-normal">Daftar Menu</h5>
                <h1 class="mb-5">Menu Terfavorit Kami</h1>
            </div>

            @if($kategoris->isEmpty())
                <div class="text-center text-muted py-4">
                    Belum ada kategori atau menu yang tersedia.
                </div>
            @else
                <div class="tab-class text-center wow fadeInUp" data-wow-delay="0.1s">
                    <ul class="nav nav-pills d-inline-flex justify-content-center border-bottom mb-5 flex-wrap">
                        @foreach($kategoris as $kat)
                            @php $katKey = $kat->getKey(); @endphp
                            <li class="nav-item">
                                <a class="d-flex align-items-center text-start mx-3 {{ $loop->first ? 'ms-0 active' : '' }} pb-3" data-bs-toggle="pill" href="#tab-kategori-{{ $katKey }}">
                                    <i class="fa fa-utensils fa-2x text-primary"></i>
                                    <div class="ps-3">
                                        <small class="text-body">Kategori</small>
                                        <h6 class="mt-n1 mb-0">{{ $kat->nama_kategori }}</h6>
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    </ul>

                    <div class="tab-content">
                        @foreach($kategoris as $kat)
                            @php
                                $katKey = $kat->getKey();
                                $itemsInCategory = $menus->where('kategori_id', $katKey);
                            @endphp

                            <div id="tab-kategori-{{ $katKey }}" class="tab-pane fade {{ $loop->first ? 'show active' : '' }} p-0">
                                @if($itemsInCategory->isEmpty())
                                    <div class="text-center text-muted py-4">
                                        Belum ada menu pada kategori {{ $kat->nama_kategori }}.
                                    </div>
                                @else
                                    <div class="row g-4">
                                        @foreach($itemsInCategory as $item)
                                            @php
                                                $galleryImages = $item->images ?? collect();
                                                $allPhotoPaths = collect();

                                                foreach ($galleryImages as $img) {
                                                    if (!empty($img->gambar)) {
                                                        $allPhotoPaths->push($img->gambar);
                                                    }
                                                }

                                                if (!empty($item->foto) && !$allPhotoPaths->contains($item->foto)) {
                                                    $allPhotoPaths->prepend($item->foto);
                                                }

                                                $primaryPhoto = $allPhotoPaths->first()
                                                    ? asset('storage/' . $allPhotoPaths->first())
                                                    : asset('assets-guest/img/menu-1.jpg');

                                                $photoUrlsJson = $allPhotoPaths->map(fn($p) => asset('storage/' . $p))->values()->toJson();
                                            @endphp

                                            <div class="col-lg-6">
                                                <div class="d-flex align-items-center">
                                                    <img class="flex-shrink-0 img-fluid rounded"
                                                         src="{{ $primaryPhoto }}"
                                                         alt="{{ $item->nama_menu }}"
                                                         style="width: 80px; height: 80px; object-fit: cover; {{ $allPhotoPaths->count() > 1 ? 'cursor: pointer;' : '' }}"
                                                         @if($allPhotoPaths->count() > 1)
                                                             onclick='openRestoriaGallery(@json($item->nama_menu), {!! $photoUrlsJson !!})'
                                                             title="Klik untuk melihat {{ $allPhotoPaths->count() }} foto"
                                                         @endif>

                                                    <div class="w-100 d-flex flex-column text-start ps-4">
                                                        <h5 class="d-flex justify-content-between border-bottom pb-2">
                                                            <span>
                                                                {{ $item->nama_menu }}
                                                                @if($allPhotoPaths->count() > 1)
                                                                    <button type="button"
                                                                            class="badge bg-primary border-0 ms-1"
                                                                            style="font-size: 0.7rem; cursor: pointer;"
                                                                            onclick='openRestoriaGallery(@json($item->nama_menu), {!! $photoUrlsJson !!})'>
                                                                        {{ $allPhotoPaths->count() }} Foto
                                                                    </button>
                                                                @endif
                                                            </span>
                                                            <span class="text-primary">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                                                        </h5>
                                                        <small class="fst-italic">{{ $item->deskripsi ?: 'Hidangan spesial pilihan Restoria.' }}</small>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
    <!-- Menu End -->

    <!-- Popup Galeri Foto Menu (Murni JS Polos, Anti Macet) -->
    <div id="restoriaGalleryOverlay"
         onclick="if(event.target === this) closeRestoriaGallery();"
         style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.75); z-index: 99999; align-items: center; justify-content: center; padding: 16px;">
        <div style="background: #fff; color: #0F172B; width: 100%; max-width: 560px; border-radius: 8px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.35);">
            <div style="display: flex; align-items: center; justify-content: space-between; padding: 14px 18px; border-bottom: 1px solid #e5e7eb;">
                <h5 id="restoriaGalleryTitle" style="margin: 0; font-size: 1.1rem; font-weight: 600;">Galeri Foto Menu</h5>
                <button type="button"
                        onclick="closeRestoriaGallery()"
                        style="background: transparent; border: none; font-size: 1.5rem; line-height: 1; cursor: pointer; color: #333;">
                    &times;
                </button>
            </div>
            <div id="restoriaGalleryBody"
                 style="padding: 18px; display: flex; flex-wrap: wrap; gap: 14px; justify-content: center; max-height: 75vh; overflow-y: auto;">
            </div>
        </div>
    </div>

    <!-- Reservation Start -->
    <div class="container-xxl py-5 px-0 wow fadeInUp" data-wow-delay="0.1s" id="booking">
        <div class="row g-0">
            <div class="col-md-6">
                <div class="video">
                    <button type="button" class="btn-play" data-bs-toggle="modal" data-src="https://www.youtube.com/embed/DWRcNpR6Kdc" data-bs-target="#videoModal">
                        <span></span>
                    </button>
                </div>
            </div>
            <div class="col-md-6 bg-dark d-flex align-items-center">
                <div class="p-5 wow fadeInUp" data-wow-delay="0.2s">
                    <h5 class="section-title ff-secondary text-start text-primary fw-normal">Reservasi</h5>
                    <h1 class="text-white mb-4">Pesan Meja Secara Online</h1>
                    @if(session('reservation_success'))
                        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                            {{ session('reservation_success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <script>
                            alert("{{ session('reservation_success') }}");
                        </script>
                    @endif

                    <form action="{{ route('reservations.store') }}" method="POST">
                        @csrf

                        <div class="row g-3">
                            <!-- Baris 1: Nama & Email -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" name="name" class="form-control" id="name" placeholder="Nama Anda" required>
                                    <label for="name">Nama Anda</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" name="email" class="form-control" id="email" placeholder="Email Anda" required>
                                    <label for="email">Email Anda</label>
                                </div>
                            </div>

                            <!-- Baris 2: Pilih Meja & Tanggal Waktu -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select name="table_id" class="form-select" id="table_id" required>
                                        <option value="">Pilih Meja</option>
                                        @foreach($tables as $table)
                                            <option value="{{ $table->id }}">
                                                {{ $table->table_number }} - {{ $table->location }} (Kapasitas: {{ $table->capacity }} Orang)
                                            </option>
                                        @endforeach
                                    </select>
                                    <label for="table_id">Pilih Meja</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="datetime-local" name="reservation_date" class="form-control" id="reservation_date" required>
                                    <label for="reservation_date">Tanggal & Waktu</label>
                                </div>
                            </div>

                            <!-- Baris 3: Jumlah Orang & Catatan Khusus SEJAJAR -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="number" name="guests_count" class="form-control" id="guests_count" placeholder="Jumlah Orang" min="1" required>
                                    <label for="guests_count">Jumlah Orang</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" name="special_requests" class="form-control" id="special_requests" placeholder="Catatan Khusus (Opsional)">
                                    <label for="special_requests">Catatan Khusus (Opsional)</label>
                                </div>
                            </div>

                            <!-- Tombol Submit -->
                            <div class="col-12">
                                <button class="btn btn-primary w-100 py-3" type="submit">Pesan Meja Sekarang</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content rounded-0">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Video Youtube</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="ratio ratio-16x9">
                        <iframe class="embed-responsive-item" src="" id="video" allowfullscreen allowscriptaccess="always" allow="autoplay"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Reservation End -->

    <!-- Team Start -->
    <div class="container-xxl pt-5 pb-3" id="team">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h5 class="section-title ff-secondary text-center text-primary fw-normal">Anggota Tim</h5>
                <h1 class="mb-5">Koki Andal Kami</h1>
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="team-item text-center rounded overflow-hidden">
                        <div class="rounded-circle overflow-hidden m-4">
                            <img class="img-fluid" src="{{ asset('assets-guest/img/team-1.jpg') }}" alt="">
                        </div>
                        <h5 class="mb-0">Chef Alexander</h5>
                        <small>Head Chef</small>
                        <div class="d-flex justify-content-center mt-3">
                            <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="team-item text-center rounded overflow-hidden">
                        <div class="rounded-circle overflow-hidden m-4">
                            <img class="img-fluid" src="{{ asset('assets-guest/img/team-2.jpg') }}" alt="">
                        </div>
                        <h5 class="mb-0">Chef Raymond</h5>
                        <small>Executive Chef</small>
                        <div class="d-flex justify-content-center mt-3">
                            <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="team-item text-center rounded overflow-hidden">
                        <div class="rounded-circle overflow-hidden m-4">
                            <img class="img-fluid" src="{{ asset('assets-guest/img/team-3.jpg') }}" alt="">
                        </div>
                        <h5 class="mb-0">Chef Nicholas</h5>
                        <small>Sous Chef</small>
                        <div class="d-flex justify-content-center mt-3">
                            <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.7s">
                    <div class="team-item text-center rounded overflow-hidden">
                        <div class="rounded-circle overflow-hidden m-4">
                            <img class="img-fluid" src="{{ asset('assets-guest/img/team-4.jpg') }}" alt="">
                        </div>
                        <h5 class="mb-0">Chef Benjamin</h5>
                        <small>Pastry Chef</small>
                        <div class="d-flex justify-content-center mt-3">
                            <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Team End -->

    <!-- Testimonial Start -->
    <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s" id="testimonial">
        <div class="container">
            <div class="text-center">
                <h5 class="section-title ff-secondary text-center text-primary fw-normal">Testimonial</h5>
                <h1 class="mb-5">Apa Kata Pelanggan Kami!</h1>
            </div>
            <div class="owl-carousel testimonial-carousel">
                <div class="testimonial-item bg-transparent border rounded p-4">
                    <i class="fa fa-quote-left fa-2x text-primary mb-3"></i>
                    <p>Makanan di Restoria sangat lezat dan bumbunya benar-benar meresap. Suasana cafenya juga sangat nyaman untuk tempat nongkrong maupun kerja santai.</p>
                    <div class="d-flex align-items-center">
                        <img class="img-fluid flex-shrink-0 rounded-circle" src="{{ asset('assets-guest/img/testimonial-1.jpg') }}" style="width: 50px; height: 50px;">
                        <div class="ps-3">
                            <h5 class="mb-1">Siti Sarah</h5>
                            <small>Food Blogger</small>
                        </div>
                    </div>
                </div>
                <div class="testimonial-item bg-transparent border rounded p-4">
                    <i class="fa fa-quote-left fa-2x text-primary mb-3"></i>
                    <p>Pelayanan yang sangat cepat dan ramah! Menu steak dan kopi arennya juara banget. Pasti bakal sering balik lagi ke Restoria bersama teman-teman.</p>
                    <div class="d-flex align-items-center">
                        <img class="img-fluid flex-shrink-0 rounded-circle" src="{{ asset('assets-guest/img/testimonial-2.jpg') }}" style="width: 50px; height: 50px;">
                        <div class="ps-3">
                            <h5 class="mb-1">Andi Pratama</h5>
                            <small>Karyawan Swasta</small>
                        </div>
                    </div>
                </div>
                <div class="testimonial-item bg-transparent border rounded p-4">
                    <i class="fa fa-quote-left fa-2x text-primary mb-3"></i>
                    <p>Restoria jadi tempat favorit keluarga saya untuk makan malam akhir pekan. Tempatnya bersih, estetis, dan pilihan menunya sangat bervariasi.</p>
                    <div class="d-flex align-items-center">
                        <img class="img-fluid flex-shrink-0 rounded-circle" src="{{ asset('assets-guest/img/testimonial-3.jpg') }}" style="width: 50px; height: 50px;">
                        <div class="ps-3">
                            <h5 class="mb-1">Budi Santoso</h5>
                            <small>Pengusaha</small>
                        </div>
                    </div>
                </div>
                <div class="testimonial-item bg-transparent border rounded p-4">
                    <i class="fa fa-quote-left fa-2x text-primary mb-3"></i>
                    <p>Sangat menyukai konsep gabungan cafe & resto di Restoria! Rasa makanan bintang lima tapi harganya tetap bersahabat. Recommended banget!</p>
                    <div class="d-flex align-items-center">
                        <img class="img-fluid flex-shrink-0 rounded-circle" src="{{ asset('assets-guest/img/testimonial-4.jpg') }}" style="width: 50px; height: 50px;">
                        <div class="ps-3">
                            <h5 class="mb-1">Dewi Lestari</h5>
                            <small>Desainer Grafis</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Testimonial End -->

    <script>
        function openRestoriaGallery(menuName, photoUrls) {
            const overlay = document.getElementById('restoriaGalleryOverlay');
            const title = document.getElementById('restoriaGalleryTitle');
            const body = document.getElementById('restoriaGalleryBody');

            if (!overlay || !title || !body) return;

            title.textContent = 'Galeri Foto - ' + menuName;
            body.innerHTML = '';

            if (!Array.isArray(photoUrls) || photoUrls.length === 0) {
                body.innerHTML = '<p style="margin:0;">Tidak ada foto tambahan.</p>';
            } else {
                photoUrls.forEach((url, idx) => {
                    const card = document.createElement('div');
                    card.style.textAlign = 'center';

                    const img = document.createElement('img');
                    img.src = url;
                    img.alt = menuName + ' ' + (idx + 1);
                    img.style.width = '220px';
                    img.style.height = '180px';
                    img.style.objectFit = 'cover';
                    img.style.borderRadius = '6px';
                    img.style.border = '1px solid #ddd';
                    img.style.display = 'block';

                    const label = document.createElement('div');
                    label.textContent = 'Foto ' + (idx + 1);
                    label.style.fontSize = '0.8rem';
                    label.style.color = '#666';
                    label.style.marginTop = '4px';

                    card.appendChild(img);
                    card.appendChild(label);
                    body.appendChild(card);
                });
            }

            overlay.style.display = 'flex';
        }

        function closeRestoriaGallery() {
            const overlay = document.getElementById('restoriaGalleryOverlay');
            if (overlay) {
                overlay.style.display = 'none';
            }
        }
    </script>
@endsection