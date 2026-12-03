<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="se-page-head">
    <div class="container">
        <span class="se-eyebrow">Kontak</span>
        <h1>Ada pertanyaan soal pesanan?</h1>
        <p>Hubungi kami lewat salah satu saluran berikut. Sertakan nomor pesanan agar kami bisa membantu lebih cepat.</p>
    </div>
</section>

<section class="se-section">
    <div class="container">
        <div class="row g-3">
            <div class="col-md-6 col-lg-3">
                <div class="se-card se-contact-card">
                    <i class="bi bi-whatsapp"></i>
                    <h3>WhatsApp</h3>
                    <p>0812-0000-1234</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="se-card se-contact-card">
                    <i class="bi bi-envelope"></i>
                    <h3>Email</h3>
                    <p>halo@shopease.test</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="se-card se-contact-card">
                    <i class="bi bi-geo-alt"></i>
                    <h3>Alamat</h3>
                    <p>Jl. Contoh Raya No. 1, Surabaya</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="se-card se-contact-card">
                    <i class="bi bi-clock"></i>
                    <h3>Jam Layanan</h3>
                    <p>Senin–Sabtu, 08.00–17.00</p>
                </div>
            </div>
        </div>

        <div class="se-card p-4 mt-3">
            <h2 class="h5">Pertanyaan yang sering diajukan</h2>
            <div class="accordion se-accordion" id="faq">
                <div class="accordion-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">Berapa lama pembayaran diverifikasi?</button>
                    </h3>
                    <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faq">
                        <div class="accordion-body">Admin memeriksa bukti transfer paling lambat 1x24 jam pada hari kerja.</div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">Bagaimana jika bukti pembayaran ditolak?</button>
                    </h3>
                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faq">
                        <div class="accordion-body">Status pembayaran berubah menjadi ditolak dan kamu bisa mengunggah ulang bukti yang benar dari halaman detail pesanan.</div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">Di mana saya melihat nomor resi?</button>
                    </h3>
                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faq">
                        <div class="accordion-body">Nomor resi muncul di halaman Pesanan Saya setelah operator mengirim paket.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
