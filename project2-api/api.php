<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$dataFile = __DIR__ . '/umkm_data.json';

// Data awal jika file JSON belum ada
$defaultData = [
    [
        "id" => 1,
        "nama" => "Borondong & Keripik Kaca Teh Nining",
        "kategori" => "Kuliner",
        "kecamatan" => "Ciparay",
        "alamat" => "Jl. Raya Laswi No. 112, Pakutandang, Kec. Ciparay, Kab. Bandung",
        "jamBuka" => "08.00 - 20.00 WIB",
        "kontak" => "6281234567801",
        "pemilik" => "Nining Suryani",
        "deskripsiSingkat" => "Oleh-oleh khas Ciparay dengan resep tradisional renyah dan gurih sejak 2015.",
        "deskripsiLengkap" => "Menyediakan aneka camilan khas Sunda khususnya Borondong garing, keripik kaca pedas daun jeruk, dan rangginang ketan asli Ciparay.",
        "layanan" => ["Borondong Ketan Manis", "Keripik Kaca Daun Jeruk", "Paket Oleh-Oleh Khas Bandung"],
        "hargaMulai" => "Rp 15.000",
        "gambar" => "https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=800&q=80",
        "mapsLink" => "https://maps.google.com/?q=Ciparay+Bandung"
    ],
    [
        "id" => 2,
        "nama" => "Bengkel & Servis Motor Kang Dadan",
        "kategori" => "Jasa",
        "kecamatan" => "Ciparay",
        "alamat" => "Jl. Moch. Ramdan No. 45, Sarimahi, Kec. Ciparay, Kab. Bandung",
        "jamBuka" => "07.30 - 17.30 WIB",
        "kontak" => "6281234567802",
        "pemilik" => "Dadan Hermawan",
        "deskripsiSingkat" => "Jasa servis ringan, ganti oli, tune-up injeksi, dan panggilan darurat area Ciparay.",
        "deskripsiLengkap" => "Melayani perawatan rutin semua jenis motor matic dan bebek serta servis panggilan ke rumah area Ciparay.",
        "layanan" => ["Servis Rutin & Injeksi", "Ganti Oli & Sparepart Original", "Servis Panggilan Area Ciparay"],
        "hargaMulai" => "Rp 35.000",
        "gambar" => "https://images.unsplash.com/photo-1558981403-c5f9899a28bc?auto=format&fit=crop&w=800&q=80",
        "mapsLink" => "https://maps.google.com/?q=Ciparay+Bandung"
    ]
];

if (!file_exists($dataFile)) {
    file_put_contents($dataFile, json_encode($defaultData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

$items = json_decode(file_get_contents($dataFile), true);
if (!is_array($items)) {
    $items = [];
}

$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

function simpanData($file, $data) {
    file_put_contents($file, json_encode(array_values($data), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

switch ($method) {
    case 'GET':
        if ($id !== null) {
            foreach ($items as $item) {
                if ((int)$item['id'] === $id) {
                    echo json_encode(["status" => "success", "data" => $item], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                    exit;
                }
            }
            http_response_code(404);
            echo json_encode(["status" => "error", "message" => "Data UMKM tidak ditemukan"]);
        } else {
            echo json_encode(["status" => "success", "total" => count($items), "data" => $items], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }
        break;

    case 'POST':
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input || empty($input['nama']) || empty($input['kategori'])) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Field 'nama' dan 'kategori' wajib diisi"]);
            exit;
        }

        $maxId = 0;
        foreach ($items as $item) {
            if ((int)$item['id'] > $maxId) {
                $maxId = (int)$item['id'];
            }
        }

        $newItem = [
            "id" => $maxId + 1,
            "nama" => $input['nama'],
            "kategori" => $input['kategori'],
            "kecamatan" => $input['kecamatan'] ?? "Ciparay",
            "alamat" => $input['alamat'] ?? "",
            "jamBuka" => $input['jamBuka'] ?? "08.00 - 17.00 WIB",
            "kontak" => $input['kontak'] ?? "",
            "pemilik" => $input['pemilik'] ?? "",
            "deskripsiSingkat" => $input['deskripsiSingkat'] ?? "",
            "deskripsiLengkap" => $input['deskripsiLengkap'] ?? "",
            "layanan" => $input['layanan'] ?? [],
            "hargaMulai" => $input['hargaMulai'] ?? "Rp 0",
            "gambar" => $input['gambar'] ?? "",
            "mapsLink" => $input['mapsLink'] ?? ""
        ];

        $items[] = $newItem;
        simpanData($dataFile, $items);
        http_response_code(201);
        echo json_encode(["status" => "success", "message" => "Data UMKM berhasil ditambahkan", "data" => $newItem], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        break;

    case 'PUT':
        if ($id === null) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Parameter id wajib disertakan pada URL (?id=...)"]);
            exit;
        }
        $input = json_decode(file_get_contents("php://input"), true);
        foreach ($items as &$item) {
            if ((int)$item['id'] === $id) {
                foreach ($input as $key => $val) {
                    if ($key !== 'id') {
                        $item[$key] = $val;
                    }
                }
                simpanData($dataFile, $items);
                echo json_encode(["status" => "success", "message" => "Data UMKM berhasil diperbarui", "data" => $item], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                exit;
            }
        }
        http_response_code(404);
        echo json_encode(["status" => "error", "message" => "Data UMKM dengan id tersebut tidak ditemukan"]);
        break;

    case 'DELETE':
        if ($id === null) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Parameter id wajib disertakan pada URL (?id=...)"]);
            exit;
        }
        $newItems = [];
        $found = false;
        foreach ($items as $item) {
            if ((int)$item['id'] === $id) {
                $found = true;
                continue;
            }
            $newItems[] = $item;
        }
        if (!$found) {
            http_response_code(404);
            echo json_encode(["status" => "error", "message" => "Data UMKM dengan id tersebut tidak ditemukan"]);
            exit;
        }
        simpanData($dataFile, $newItems);
        echo json_encode(["status" => "success", "message" => "Data UMKM berhasil dihapus"]);
        break;

    default:
        http_response_code(405);
        echo json_encode(["status" => "error", "message" => "Method tidak diizinkan"]);
        break;
}