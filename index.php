
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SMK MUMA MJ - Creative Store</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #fff0f8;
    color: #333;
}

/* HEADER */
header {
    background: linear-gradient(90deg,#641b91,#e64da6);
    color: white;
    padding: 20px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.logo {
    font-size: 25px;
    font-weight: bold;
}

.logo small {
    font-size: 13px;
}

nav a {
    color: white;
    text-decoration: none;
    margin: 10px;
    font-weight: bold;
}

nav a:hover {
    color: #ffd6ee;
}

header button {
    background: #ffacd9;
    color: #641b91;
    border: none;
    padding: 12px 18px;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
}

/* BERANDA */
.hero {
    background: linear-gradient(120deg,#641b91,#e64da6);
    color: white;
    text-align: center;
    padding: 110px 20px;
}

.hero h1 {
    font-size: 45px;
    margin-bottom: 10px;
}

.hero h2 {
    font-size: 30px;
    margin-bottom: 15px;
}

.hero p {
    margin-bottom: 30px;
    line-height: 1.8;
}

.hero a {
    background: #ffacd9;
    color: #641b91;
    padding: 14px 28px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
}

/* PRODUK */
.container {
    padding: 60px 7%;
}

.judul {
    text-align: center;
    color: #641b91;
    margin-bottom: 30px;
    font-size: 30px;
}

.kategori {
    text-align: center;
    margin-bottom: 35px;
}

.kategori button {
    background: #7627a5;
    color: white;
    border: none;
    padding: 12px 22px;
    margin: 5px;
    border-radius: 5px;
    cursor: pointer;
}

.kategori button:hover {
    background: #e64da6;
}

.produk-container {
    display: grid;
    grid-template-columns:
    repeat(auto-fit,minmax(230px,1fr));
    gap: 25px;
}

.card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    text-align: center;
    box-shadow: 0 4px 12px #a64d8a30;
    padding-bottom: 20px;
    transition: .3s;
}

.card:hover {
    transform: translateY(-7px);
}

.card img {
    width: 100%;
    height: 220px;
    object-fit: cover;
}

.card h3 {
    margin: 15px;
    color: #641b91;
}

.card p {
    margin: 10px;
}

.harga {
    color: #e64da6;
    font-size: 20px;
    font-weight: bold;
}

.card button {
    background: #7627a5;
    color: white;
    border: none;
    padding: 12px 20px;
    cursor: pointer;
    border-radius: 5px;
    margin-top: 10px;
}

.card button:hover {
    background: #e64da6;
}

/* TENTANG */
.tentang {
    background: linear-gradient(120deg,#efd3ff,#ffd6eb);
    padding: 60px 10%;
    text-align: center;
    line-height: 1.9;
}

.tentang h2 {
    color: #641b91;
    margin-bottom: 20px;
}

/* KONTAK */
.kontak {
    padding: 60px 10%;
    text-align: center;
    line-height: 2;
}

/* FOOTER */
footer {
    background: linear-gradient(90deg,#641b91,#e64da6);
    color: white;
    text-align: center;
    padding: 25px;
    line-height: 1.8;
}

/* MODAL KERANJANG */
.modal {
    display: none;
    position: fixed;
    inset: 0;
    background: #0009;
    justify-content: center;
    align-items: center;
    padding: 15px;
    z-index: 100;
}

.modal-content {
    background: white;
    padding: 25px;
    width: 100%;
    max-width: 450px;
    border-radius: 12px;
    max-height: 85vh;
    overflow-y: auto;
}

.modal-content h2 {
    color: #641b91;
    margin-bottom: 20px;
}

.modal-content p {
    padding: 12px 0;
    border-bottom: 1px solid #ddd;
}

.close {
    float: right;
    cursor: pointer;
    border: none;
    background: none;
    font-size: 22px;
}

.checkout {
    background: #e64da6;
    color: white;
    border: none;
    width: 100%;
    padding: 14px;
    margin-top: 20px;
    cursor: pointer;
    border-radius: 5px;
    font-weight: bold;
}

.checkout:hover {
    background: #641b91;
}

@media(max-width:600px) {
    header {
        justify-content: center;
        text-align: center;
    }

    nav {
        width: 100%;
    }

    nav a {
        display: inline-block;
        margin: 7px;
    }

    .hero h1 {
        font-size: 30px;
    }

    .hero h2 {
        font-size: 23px;
    }
}
</style>
</head>

<body>

<!-- HEADER -->
<header>

    <div class="logo">
        SMK MUMA MJ
        <br>
        <small>CREATIVE STORE</small>
    </div>

    <nav>
        <a href="#home">Home</a>
        <a href="#produk">Produk</a>
        <a href="#tentang">Tentang</a>
        <a href="#kontak">Kontak</a>
    </nav>

    <button onclick="bukaKeranjang()">
        🛒 Keranjang (<span id="jumlah">0</span>)
    </button>

</header>

<!-- BERANDA -->
<section class="hero" id="home">

    <h1>SMK MUMA MJ</h1>

    <h2>CREATIVE STORE</h2>

    <p>
        Selamat Datang di Toko Online SMK MUMA MJ.
        <br>
        Belanja produk kreatif hasil karya siswa
        jurusan TITL, DKV, dan TKR.
    </p>

    <a href="#produk">BELANJA SEKARANG</a>

</section>

<!-- KATALOG PRODUK -->
<section class="container" id="produk">

    <h2 class="judul">KATALOG PRODUK KAMI</h2>

    <div class="kategori">

        <button onclick="filterProduk('Semua')">
            Semua Produk
        </button>

        <button onclick="filterProduk('TITL')">
            TITL
        </button>

        <button onclick="filterProduk('DKV')">
            DKV
        </button>

        <button onclick="filterProduk('TKR')">
            TKR
        </button>

    </div>

    <div class="produk-container" id="daftarProduk"></div>

</section>

<!-- TENTANG KAMI -->
<section class="tentang" id="tentang">

    <h2>TENTANG SMK MUMA MJ</h2>

    <p>
        SMK MUMA MJ Creative Store merupakan website
        e-commerce yang menyediakan berbagai produk
        hasil karya siswa SMK.

        Kami menghadirkan produk dari tiga jurusan,
        yaitu TITL, DKV, dan TKR.

        Mulai dari mesin potong rumput, kaos sablon,
        hingga hiasan dinding dari besi.

        Website ini dibuat sebagai media pemasaran
        produk kreatif dan kewirausahaan siswa.
    </p>

</section>

<!-- KONTAK -->
<section class="kontak" id="kontak">

    <h2>HUBUNGI KAMI</h2>

    <p>
        Nama Toko: SMK MUMA MJ Creative Store
        <br>
        WhatsApp: 081234567890
        <br>
        Email: smkcreativestore@gmail.com
    </p>

</section>

<!-- FOOTER -->
<footer>

    <h3>SMK MUMA MJ</h3>

    <p>
        Creative Store | TITL | DKV | TKR
    </p>

    <p>
        © 2026 SMK MUMA MJ. All Rights Reserved.
    </p>

</footer>

<!-- KERANJANG -->
<div class="modal" id="modal">

    <div class="modal-content">

        <button class="close" onclick="tutupKeranjang()">
            ✕
        </button>

        <h2>KERANJANG BELANJA</h2>

        <div id="isiKeranjang"></div>

        <h3 id="total">Total: Rp0</h3>

        <button class="checkout" onclick="checkout()">
            CHECKOUT WHATSAPP
        </button>

    </div>

</div>

<script>

// DATA PRODUK
const produk = [

{
    nama: "Mesin Potong Rumput",
    kategori: "TITL",
    harga: 850000,
    gambar: "https://placehold.co/600x400/eee0ff/641b91?text=Mesin+Potong+Rumput"
},

{
    nama: "Mesin Potong Rumput Elektrik",
    kategori: "TITL",
    harga: 650000,
    gambar: "https://placehold.co/600x400/eee0ff/641b91?text=Mesin+Rumput+Elektrik"
},

{
    nama: "Kaos Sablon Custom",
    kategori: "DKV",
    harga: 85000,
    gambar: "https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=600"
},

{
    nama: "Kaos Desain Grafis",
    kategori: "DKV",
    harga: 100000,
    gambar: "https://placehold.co/600x400/ffe0f2/9c276b?text=Kaos+Desain+Grafis"
},

{
    nama: "Hiasan Dinding Besi",
    kategori: "TKR",
    harga: 150000,
    gambar: "https://placehold.co/600x400/eee0ff/641b91?text=Hiasan+Dinding+Besi"
},

{
    nama: "Dekorasi Besi Custom",
    kategori: "TKR",
    harga: 200000,
    gambar: "https://placehold.co/600x400/ffe0f2/9c276b?text=Dekorasi+Besi+Custom"
}

];

// KERANJANG
let keranjang = [];

// FORMAT HARGA
function rupiah(angka) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    }).format(angka);
}

// TAMPIL PRODUK
function tampilProduk(data) {

    let tempat = document.getElementById("daftarProduk");

    tempat.innerHTML = data.map(item => `

        <div class="card">

            <img
                src="${item.gambar}"
                alt="${item.nama}"
                onerror="this.src='https://placehold.co/600x400?text=Foto+Produk'"
            >

            <h3>${item.nama}</h3>

            <p>Jurusan ${item.kategori}</p>

            <p class="harga">
                ${rupiah(item.harga)}
            </p>

            <button onclick="tambahKeranjang('${item.nama}')">
                + Tambah Keranjang
            </button>

        </div>

    `).join("");

}

// FILTER PRODUK
function filterProduk(kategori) {

    if(kategori === "Semua") {

        tampilProduk(produk);

    } else {

        let hasil = produk.filter(
            item => item.kategori === kategori
        );

        tampilProduk(hasil);

    }

}

// TAMBAH KERANJANG
function tambahKeranjang(nama) {

    let item = produk.find(
        p => p.nama === nama
    );

    keranjang.push(item);

    document.getElementById("jumlah").innerText =
        keranjang.length;

    alert("Produk berhasil ditambahkan ke keranjang!");

}

// BUKA KERANJANG
function bukaKeranjang() {

    document.getElementById("modal").style.display = "flex";

    let isi = document.getElementById("isiKeranjang");

    if(keranjang.length === 0) {

        isi.innerHTML = "<p>Keranjang masih kosong.</p>";

    } else {

        isi.innerHTML = keranjang.map(item => `

            <p>
                ${item.nama} - ${rupiah(item.harga)}
            </p>

        `).join("");

    }

    let total = keranjang.reduce(
        (sum,item) => sum + item.harga, 0
    );

    document.getElementById("total").innerText =
        "Total: " + rupiah(total);

}

// TUTUP KERANJANG
function tutupKeranjang() {

    document.getElementById("modal").style.display = "none";

}

// CHECKOUT
function checkout() {

    if(keranjang.length === 0) {

        alert("Keranjang masih kosong!");

        return;

    }

    // GANTI DENGAN NOMOR WHATSAPP PENJUAL
    let nomorWA = "6281234567890";

    let pesan = "Halo SMK MUMA MJ, saya ingin memesan:%0A";

    keranjang.forEach((item,index) => {

        pesan += `${index+1}. ${item.nama} - ${rupiah(item.harga)}%0A`;

    });

    let total = keranjang.reduce(
        (sum,item) => sum + item.harga, 0
    );

    pesan += `%0ATotal: ${rupiah(total)}`;

    window.open(
        "https://wa.me/" + nomorWA +
        "?text=" + encodeURIComponent(
            decodeURIComponent(pesan)
        ),
        "_blank"
    );

}

// MENAMPILKAN PRODUK SAAT WEBSITE DIBUKA
tampilProduk(produk);

</script>

</body>
</html>
