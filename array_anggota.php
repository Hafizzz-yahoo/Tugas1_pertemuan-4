<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center mb-4">Data Anggota Perpustakaan</h2>

    <?php
    // Data Anggota (Multidimensional Array)
    $anggota_list = [
        [
            "id" => "AGT-001",
            "nama" => "Budi Santoso",
            "email" => "budi@email.com",
            "telepon" => "081234567890",
            "alamat" => "Jakarta",
            "tanggal_daftar" => "2024-01-15",
            "status" => "Aktif",
            "total_pinjaman" => 5
        ],
        [
            "id" => "AGT-002",
            "nama" => "Siti Aminah",
            "email" => "siti@email.com",
            "telepon" => "082345678901",
            "alamat" => "Bandung",
            "tanggal_daftar" => "2024-02-10",
            "status" => "Aktif",
            "total_pinjaman" => 8
        ],
        [
            "id" => "AGT-003",
            "nama" => "Andi Saputra",
            "email" => "andi@email.com",
            "telepon" => "083456789012",
            "alamat" => "Surabaya",
            "tanggal_daftar" => "2024-03-05",
            "status" => "Non-Aktif",
            "total_pinjaman" => 2
        ],
        [
            "id" => "AGT-004",
            "nama" => "Dewi Lestari",
            "email" => "dewi@email.com",
            "telepon" => "084567890123",
            "alamat" => "Yogyakarta",
            "tanggal_daftar" => "2024-01-25",
            "status" => "Aktif",
            "total_pinjaman" => 10
        ],
        [
            "id" => "AGT-005",
            "nama" => "Rizky Pratama",
            "email" => "rizky@email.com",
            "telepon" => "085678901234",
            "alamat" => "Semarang",
            "tanggal_daftar" => "2024-04-01",
            "status" => "Non-Aktif",
            "total_pinjaman" => 3
        ]
    ];

    // Hitung statistik
    $total_anggota = count($anggota_list);
    $aktif = 0;
    $nonaktif = 0;
    $total_pinjaman = 0;

    $teraktif = $anggota_list[0];

    foreach ($anggota_list as $anggota) {
        if ($anggota['status'] == "Aktif") {
            $aktif++;
        } else {
            $nonaktif++;
        }

        $total_pinjaman += $anggota['total_pinjaman'];

        if ($anggota['total_pinjaman'] > $teraktif['total_pinjaman']) {
            $teraktif = $anggota;
        }
    }

    $persen_aktif = ($aktif / $total_anggota) * 100;
    $persen_nonaktif = ($nonaktif / $total_anggota) * 100;
    $rata_pinjaman = $total_pinjaman / $total_anggota;

    // Filter status
    $filter = $_GET['status'] ?? "Semua";
    ?>

    <!-- Statistik -->
    <div class="row text-center mb-4">
        <div class="col-md-3">
            <div class="card shadow rounded-4 p-3">
                <h6>Total Anggota</h6>
                <h3><?= $total_anggota; ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow rounded-4 p-3">
                <h6>Aktif (%)</h6>
                <h3 class="text-success"><?= number_format($persen_aktif,1); ?>%</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow rounded-4 p-3">
                <h6>Non-Aktif (%)</h6>
                <h3 class="text-danger"><?= number_format($persen_nonaktif,1); ?>%</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow rounded-4 p-3">
                <h6>Rata Pinjaman</h6>
                <h3><?= number_format($rata_pinjaman,1); ?></h3>
            </div>
        </div>
    </div>

    <!-- Anggota Teraktif -->
    <div class="alert alert-info">
        <strong>Anggota Teraktif:</strong> <?= $teraktif['nama']; ?> 
        (<?= $teraktif['total_pinjaman']; ?> peminjaman)
    </div>

    <!-- Filter -->
    <form method="GET" class="mb-3">
        <select name="status" class="form-select w-25 d-inline">
            <option <?= $filter=="Semua"?"selected":""; ?>>Semua</option>
            <option <?= $filter=="Aktif"?"selected":""; ?>>Aktif</option>
            <option <?= $filter=="Non-Aktif"?"selected":""; ?>>Non-Aktif</option>
        </select>
        <button class="btn btn-primary">Filter</button>
    </form>

    <!-- Tabel -->
    <div class="card shadow rounded-4">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-dark text-center">
                    <tr>
                        <th>No</th>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Alamat</th>
                        <th>Tgl Daftar</th>
                        <th>Status</th>
                        <th>Total Pinjaman</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    foreach ($anggota_list as $anggota) {

                        if ($filter != "Semua" && $anggota['status'] != $filter) {
                            continue;
                        }

                        $badge = ($anggota['status'] == "Aktif") ? "success" : "secondary";

                        echo "<tr class='text-center'>
                                <td>$no</td>
                                <td>{$anggota['id']}</td>
                                <td>{$anggota['nama']}</td>
                                <td>{$anggota['email']}</td>
                                <td>{$anggota['telepon']}</td>
                                <td>{$anggota['alamat']}</td>
                                <td>{$anggota['tanggal_daftar']}</td>
                                <td><span class='badge bg-$badge'>{$anggota['status']}</span></td>
                                <td>{$anggota['total_pinjaman']}</td>
                              </tr>";
                        $no++;
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>