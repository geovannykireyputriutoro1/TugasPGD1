<?php
/* 1. Satu Kondisi Positif */

$kondisi_masakan = "matang";

if ($kondisi_masakan == "matang") {
    echo "Makanan siap disajikan.";
}

echo "<hr>";

/* 1. Satu Kondisi Negatif */

$kondisi_masakan = "belum matang";

if ($kondisi_masakan == "belum matang") {
    echo "Masakan harus dimasak lebih lama.";
}

echo "<hr>";

/* Dua Kondisi */

$kondisi_masakan = "gosong";

if ($kondisi_masakan == "gosong") {
    echo "Masakan tidak bisa disajikan.";
} else {
    echo "Masakan masih bisa dimakan.";
}

echo "<hr>";

/* Lebih Dari Dua Kondisi */

$kondisi_masakan = "pedas";

if ($kondisi_masakan == "sangat pedas") {
    echo "Saya akan menambahkan nasi lebih banyak.";
}
elseif ($kondisi_masakan == "pedas") {
    echo "Saya akan minum air lebih sering.";
}
elseif ($kondisi_masakan == "pas") {
    echo "Makanan bisa langsung dinikmati.";
}
elseif ($kondisi_masakan == "kurang asin") {
    echo "Saya akan menambahkan sedikit garam.";
}
elseif ($kondisi_masakan == "terlalu asin") {
    echo "Saya akan menambahkan air atau bahan lain.";
}
elseif ($kondisi_masakan == "gosong") {
    echo "Masakan tidak akan disajikan.";
}
else {
    echo "Kondisi masakan tidak diketahui, saya akan mencicipinya terlebih dahulu.";
}

echo "<hr>";

/* Pengkondisian Bersarang */

$jenis_masakan = "sup";
$kondisi_masakan = "matang";

if ($jenis_masakan == "sup") {

    if ($kondisi_masakan == "matang") {
        echo "Sup siap disajikan.";
    }
    elseif ($kondisi_masakan == "kurang matang") {
        echo "Sup harus dimasak lebih lama.";
    }
    elseif ($kondisi_masakan == "terlalu asin") {
        echo "Tambahkan air pada sup.";
    }
    else {
        echo "Kondisi masakan tidak dikenali.";
    }

}
elseif ($jenis_masakan == "gorengan") {

    if ($kondisi_masakan == "matang") {
        echo "Gorengan siap dimakan.";
    }
    elseif ($kondisi_masakan == "kurang matang") {
        echo "Gorengan harus digoreng kembali.";
    }
    elseif ($kondisi_masakan == "gosong") {
        echo "Gorengan tidak akan disajikan.";
    }
    else {
        echo "Kondisi masakan tidak dikenali.";
    }

}
else {
    echo "Jenis masakan tidak dikenali.";
}

echo "<hr>";

/* Pengkondisian dengan Syarat DAN */

$kondisi_masakan = "matang";
$kegiatan = "makan bersama";

if ($kondisi_masakan == "matang" && $kegiatan == "makan bersama") {
    echo "Makanan akan disajikan di meja makan.";
}
elseif ($kondisi_masakan == "matang" && $kegiatan == "bekal") {
    echo "Makanan dimasukkan ke kotak bekal.";
}
elseif ($kondisi_masakan == "kurang matang" && $kegiatan == "makan") {
    echo "Masakan akan dimasak lagi.";
}
elseif ($kondisi_masakan == "gosong" && $kegiatan == "menyajikan makanan") {
    echo "Makanan tidak akan disajikan.";
}
else {
    echo "Kegiatan disesuaikan dengan kondisi masakan.";
}

echo "<hr>";

/* Pengkondisian dengan Syarat ATAU */

$kondisi_masakan = "terlalu pedas";
$kegiatan = "makan bersama anak kecil";

if ($kondisi_masakan == "terlalu pedas" || $kegiatan == "makan bersama anak kecil") {
    echo "Tambahkan air atau bahan lain agar tidak terlalu pedas.";
}
elseif ($kondisi_masakan == "terlalu asin" || $kegiatan == "menyajikan makanan untuk tamu") {
    echo "Perbaiki rasa makanan terlebih dahulu.";
}
elseif ($kondisi_masakan == "gosong" || $kegiatan == "acara penting") {
    echo "Masak ulang makanan tersebut.";
}
else {
    echo "Pikirkan terlebih dahulu apa yang tepat dilakukan.";
}
?>