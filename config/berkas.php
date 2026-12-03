<?php

return [

    /*
    |---------------------------------------------------------------------------
    | Disk Penyimpanan Berkas
    |---------------------------------------------------------------------------
    |
    | Dokumen nasabah (slip gaji, KTP, foto) bersifat rahasia dan TIDAK boleh
    | berada di disk `public` karena dapat diakses siapa pun yang mengetahui
    | URL-nya. Default memakai disk `local` (storage/app/private) yang hanya
    | dapat diakses melalui route bersandi.
    |
    */

    'disk' => env('BERKAS_DISK', 'local'),

    /*
    |---------------------------------------------------------------------------
    | Batas Ukuran & Format
    |---------------------------------------------------------------------------
    */

    'max_kb' => 4096,

    'extensi_dokumen' => ['pdf', 'doc', 'docx', 'xls', 'xlsx'],

    'extensi_foto' => ['jpg', 'jpeg', 'png', 'webp'],

];
