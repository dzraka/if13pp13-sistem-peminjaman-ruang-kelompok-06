<?php

namespace App;

enum Department: string
{
    case MagisterManajemen = 'magister_manajemen';
    case Akuntansi = 'akuntansi';
    case EkonomiSyariah = 'ekonomi_syariah';
    case Manajemen = 'manajemen';
    case ManajemenRekayasa = 'manajemen_rekayasa';
    case TeknikKimia = 'teknik_kimia';
    case TeknikLogistik = 'teknik_logistik';
    case TeknologiIndustriPertanian = 'teknologi_industri_pertanian';
    case DesainKomunikasiVisual = 'desain_komunikasi_visual';
    case Informatika = 'informatika';
    case SistemInformasi = 'sistem_informasi';
}
