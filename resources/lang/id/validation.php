<?php

return [
    'required' => ':attribute wajib diisi.',
    'image' => ':attribute harus berupa gambar.',
    'mimes' => ':attribute harus berformat: :values.',
    'max' => [
        'file' => ':attribute tidak boleh lebih dari :max kilobyte.',
    ],
    'string' => ':attribute harus berupa teks.',
    'numeric' => ':attribute harus berupa angka.',

    'attributes' => [
        'nama' => 'Nama Pelapor',
        'jenis' => 'Jenis Kejadian',
        'lokasi' => 'Lokasi Kejadian',
        'deskripsi' => 'Deskripsi Kejadian',
        'foto' => 'Foto Bukti Kejadian',
    ],
];
