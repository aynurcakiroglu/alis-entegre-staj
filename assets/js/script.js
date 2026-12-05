document.addEventListener("DOMContentLoaded", function () {
    const menuButon = document.getElementById("mobilMenuBtn");
    const anaMenu = document.getElementById("anaMenu");

    if (menuButon && anaMenu) {
        menuButon.addEventListener("click", function () {
            anaMenu.classList.toggle("acik");
        });
    }
    // Sıkça Sorulan Sorular (SSS) Akordiyon
    const sssSorular = document.querySelectorAll(".sss-soru");
    sssSorular.forEach(function (soruButon) {
        soruButon.addEventListener("click", function () {
            const suankiOge = this.parentElement;
            const acikMi = suankiOge.classList.contains("acik");

            // Diğer açık soruları kapat
            document.querySelectorAll(".sss-oge").forEach(function (oge) {
                oge.classList.remove("acik");
                const ikon = oge.querySelector(".sss-ikon");
                if (ikon) ikon.textContent = "+";
            });

            // Tıklanan kapalıysa aç
            if (!acikMi) {
                suankiOge.classList.add("acik");
                const ikon = suankiOge.querySelector(".sss-ikon");
                if (ikon) ikon.textContent = "−";
            }
        });
    });
    // İletişim Formu İstemci Taraflı Doğrulama
    const teklifFormu = document.getElementById("teklifFormu");
    if (teklifFormu) {
        teklifFormu.addEventListener("submit", function (e) {
            const adSoyad = document.getElementById("ad_soyad").value.trim();
            const telefon = document.getElementById("telefon").value.replace(/\D/g, "");
            const mesaj = document.getElementById("mesaj").value.trim();

            if (adSoyad.length < 3) {
                alert("Lütfen geçerli bir Ad Soyad girin (en az 3 karakter).");
                e.preventDefault();
                return;
            }
            if (telefon.length < 10 || telefon.length > 13) {
                alert("Lütfen geçerli bir telefon numarası girin (ör. 05XX XXX XX XX).");
                e.preventDefault();
                return;
            }
            if (mesaj.length < 10) {
                alert("Lütfen mesajınızı veya ölçü bilginizi en az 10 karakter yazın.");
                e.preventDefault();
            }
        });
    }
// Ürün Detay Görsel Büyütme (Lightbox)
    const detayGorsel = document.getElementById("urunDetayGorsel");
    const gorselModal = document.getElementById("gorselModal");
    const modalResim = document.getElementById("modalResim");
    const modalKapat = document.getElementById("modalKapat");

    if (detayGorsel && gorselModal && modalResim) {
        detayGorsel.addEventListener("click", function () {
            modalResim.src = this.src;
            gorselModal.classList.add("acik");
        });

        modalKapat.addEventListener("click", function () {
            gorselModal.classList.remove("acik");
        });

        gorselModal.addEventListener("click", function (e) {
            if (e.target === gorselModal) {
                gorselModal.classList.remove("acik");
            }
        });
    }

    // Yukarı Çık Butonu
    const yukariBtn = document.getElementById("yukariBtn");
    if (yukariBtn) {
        window.addEventListener("scroll", function () {
            if (window.scrollY > 250) {
                yukariBtn.classList.add("goster");
            } else {
                yukariBtn.classList.remove("goster");
            }
        });

        yukariBtn.addEventListener("click", function () {
            window.scrollTo({ top: 0, behavior: "smooth" });
        });
    }
});