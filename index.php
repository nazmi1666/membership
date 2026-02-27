<?php
ini_set('allow_url_fopen', 1);

$csvUrl = "https://docs.google.com/spreadsheets/d/1BPZH9tNur0epuw-tbSGw79TVkK1tKH1QMJt6IAYv370/export?format=csv&gid=1203104567";

$patientName = "";
$membershipNumber = "";
$searchInput = "";

if(isset($_GET['search'])) {

    $searchInput = trim($_GET['search']);
    // remove non-alphanumeric characters and lowercase
    $cleanSearch = strtolower(preg_replace('/[^a-z0-9]/i', '', $searchInput));

    $data = @array_map('str_getcsv', file($csvUrl));

    if($data){

        $header = array_map('trim', $data[0]);

        $namaIndex = array_search("NAMA", $header);
        $memberIndex = array_search("MEMBERSHIP NUMBER", $header);
        $icIndex = array_search("NO. KAD PENGENALAN", $header);

        unset($data[0]);

        foreach($data as $row){

            // clean data from Google Sheet
            $nama = strtolower(preg_replace('/[^a-z0-9]/i', '', trim($row[$namaIndex])));
            $ic   = strtolower(preg_replace('/[^a-z0-9]/i', '', trim($row[$icIndex])));

            if($nama == $cleanSearch || $ic == $cleanSearch){
                $patientName = $row[$namaIndex];
                $membershipNumber = $row[$memberIndex];
                break;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kad Membership Klinik Tasik Putri</title>
    <!-- Google Font Montserrat Medium -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500&display=swap" rel="stylesheet">

    <style>

        body {
            font-family: 'Montserrat', Arial, sans-serif;
            background: #f4f6f9;
            text-align: center;
            padding-top: 40px;
        }

        h2 {
            margin-bottom: 20px;
        }

        .search-box {
            margin-bottom: 30px;
        }

        input[type="text"] {
            padding: 10px;
            width: 320px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            padding: 10px 20px;
            background-color: #1f3c88;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #162d66;
        }

        /* ============================= */
        /* SAIZ SEBENAR KAD 86mm x 54mm */
        /* ============================= */

        .card {
            width: 86mm;
            height: 54mm;
            background-image: url('card-bg.png');
            background-size: 100% 100%;
            background-repeat: no-repeat;
            margin: 20px auto;
            position: relative;
            display: <?php echo $patientName ? 'block' : 'none'; ?>;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
            font-family: 'Montserrat', Arial, sans-serif;
        }

        /* Section Nama */
        .patient-section {
            position: absolute;
            top: 16mm;
            left: 8.4mm;
            width: 70%;
            text-align: left;
        }

        /* Section Membership */
        .member-section {
            position: absolute;
            top: 27mm;
            left: 8.4mm;
            width: 70%;
            text-align: left;
        }

        /* Label */
        .label {
            font-size: 8px;
            font-weight: bold;
            color: #000;
            margin-bottom: 0.4mm;
        }

        /* Data */
        .patient-name, .membership-number {
            font-size: 9px;
            font-weight: 500; /* Medium */
            text-transform: uppercase;
            color: #000;
        }

        .not-found {
            color: red;
            margin-top: 20px;
        }

        /* PRINT MODE */
        @media print {
            body * {
                visibility: hidden;
            }
            .card, .card * {
                visibility: visible;
            }
            .card {
                position: absolute;
                left: 0;
                top: 0;
            }
        }

    </style>
</head>

<body>

<h2>SEMAK KAD MEMBERSHIP KLINIK TASIK PUTRI</h2>

<div class="search-box">
    <form method="GET">
        <input type="text" name="search" placeholder="Masukkan Nama atau No. IC" required>
        <button type="submit">Search</button>
    </form>
</div>

<?php if($patientName): ?>

    <div class="card">

        <div class="patient-section">
            <div class="label">PATIENT NAME</div>
            <div class="patient-name">
                <?php echo htmlspecialchars($patientName); ?>
            </div>
        </div>

        <div class="member-section">
            <div class="label">MEMBERSHIP NUMBER</div>
            <div class="membership-number">
                <?php echo htmlspecialchars($membershipNumber); ?>
            </div>
        </div>

    </div>

<?php elseif(isset($_GET['search'])): ?>

    <div class="not-found">Rekod tidak dijumpai dalam sistem. Sila Register atau tanya staff bertugas</div>

<?php endif; ?>

</body>
</html>