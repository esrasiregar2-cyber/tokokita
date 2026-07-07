@extends('layouts.app')

@section('title', 'Tentang Profil Pembuat')

@section('content')

<div class="container mt-4">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow-lg border-0">

                <div class="card-header bg-primary text-white text-center">
                    <h2 class="mb-0">Tentang Profil Pembuat</h2>
                </div>

                <div class="card-body">

                    <div class="row">

                        <!-- Foto -->
                        <div class="col-md-4 text-center">

                            <img src="{{ asset('images/esra.jpg') }}"
                                 class="img-fluid rounded-circle shadow mb-3"
                                 width="200"
                                 height="200"
                                 alt="Foto Profil">

                            <h4 class="fw-bold">Esra Siregar</h4>
                            <p class="text-muted">
                                Mahasiswa Sistem Informasi
                            </p>

                        </div>

                        <!-- Biodata -->
                        <div class="col-md-8">

                            <table class="table table-bordered">

                                <tr>
                                    <th width="35%">Nama</th>
                                    <td>Esra Siregar</td>
                                </tr>

                                <tr>
                                    <th>NPM</th>
                                    <td>224520021</td>
                                </tr>

                                <tr>
                                    <th>Program Studi</th>
                                    <td>Sistem Informasi</td>
                                </tr>

                                <tr>
                                    <th>Universitas</th>
                                    <td>Universitas Methodist Indonesia</td>
                                </tr>

                                <tr>
                                    <th>Mata Kuliah</th>
                                    <td>Pemrograman Web</td>
                                </tr>

                                <tr>
                                    <th>Framework</th>
                                    <td>Laravel 12</td>
                                </tr>

                            </table>

                        </div>

                    </div>

                    <hr>

                    <h4 class="text-primary">
                        Tentang Aplikasi
                    </h4>

                    <p style="text-align: justify;">
                        Aplikasi ini merupakan proyek tugas mata kuliah
                        <strong>Pemrograman Web</strong> yang dibangun menggunakan
                        framework <strong>Laravel 12</strong>.
                        Sistem ini memiliki fitur manajemen produk,
                        manajemen buku, autentikasi pengguna,
                        peminjaman buku, pengelolaan pesanan produk,
                        serta pengaturan hak akses berdasarkan role pengguna.
                    </p>

                    <p style="text-align: justify;">
                        Tujuan pengembangan aplikasi ini adalah untuk
                        mempelajari implementasi konsep MVC (Model View Controller),
                        CRUD, Authentication, Middleware, Database MySQL,
                        serta penggunaan Bootstrap dalam membangun
                        antarmuka web yang responsif dan modern.
                    </p>

                </div>

                <div class="card-footer text-center text-muted">
                    © 2026 | Dibuat oleh <strong>Esra Siregar</strong>
                </div>

            </div>

        </div>

    </div>

</div>

@endsection