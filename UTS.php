<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Perhitungan Nilai Akhir Kuliah</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f1f2f6;
      margin: 40px;
    }

    h2 {
      text-align: center;
      color: #2f3542;
    }

    .container {
      background-color: #fff;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      max-width: 500px;
      margin: auto;
    }

    label {
      font-weight: bold;
      display: block;
      margin-top: 10px;
    }

    input,
    select {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    button {
      background-color: #e02adaff;
      color: white;
      border: none;
      padding: 10px 15px;
      border-radius: 5px;
      margin-top: 15px;
      cursor: pointer;
      width: 100%;
      font-size: 16px;
    }

    button:hover {
      background-color: #e02adaff;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    th,
    td {
      border: 1px solid #ccc;
      padding: 8px;
      text-align: left;
    }

    th {
      background-color: #dfe4ea;
    }
  </style>
</head>

<body>

  <h2>Perhitungan Nilai Akhir Kuliah</h2>

  <div class="container">

  
  <div class="identitas">
    <p><strong>Nama:</strong> Intan Sri Dayanti</p> <hr>
    <p><strong>NIM:</strong> 202404007</p> <hr>
    <p><strong>Program Studi:</strong> Teknologi Rekayasa Perangkat Lunak</p> <hr>
  </div><br><br>
 
    <form method="post">
      <?php
      $mahasiswa = [
        "Muhammad Sarwan Albarizi",
        "Intan Sri Dayanti",
        "Helgi Nur Alamsyah",
        "Umar Maulana Sidiq"
      ];
      $persentase = [
        "kehadiran" => 10,
        "tugas" => 30,
        "uts" => 30,
        "uas" => 30
      ];
      ?>
      <label for="nama">Nama Mahasiswa:</label>
      <select name="nama" id="nama">
        <option value="" disabled selected>Pilih Mahasiswa</option>
        <?php
        foreach ($mahasiswa as $mhs) {
          echo "<option value='$mhs'>$mhs</option>";
        }
        ?>
      </select>

      <label>Nilai Kehadiran (0-100):</label>
      <input type="number" name="kehadiran" min="0" max="100" required>

      <label>Nilai Tugas (0-100):</label>
      <input type="number" name="tugas" min="0" max="100" required>

      <label>Nilai UTS (0-100):</label>
      <input type="number" name="uts" min="0" max="100" required>

      <label>Nilai UAS (0-100):</label>
      <input type="number" name="uas" min="0" max="100" required>

      <button type="submit" name="hitung">Hitung Nilai Akhir</button>
    </form>

    <?php
    if (isset($_POST['hitung'])) {
      $nama = $_POST['nama'];
      $kehadiran = $_POST['kehadiran'];
      $tugas = $_POST['tugas'];
      $uts = $_POST['uts'];
      $uas = $_POST['uas'];

      $nilaiAkhir = ($kehadiran * $persentase['kehadiran'] / 100) +
        ($tugas * $persentase['tugas'] / 100) +
        ($uts * $persentase['uts'] / 100) +
        ($uas * $persentase['uas'] / 100);

      if ($nilaiAkhir >= 90) $index = "A";
      elseif ($nilaiAkhir >= 80) $index = "AB";
      elseif ($nilaiAkhir >= 70) $index = "B";
      elseif ($nilaiAkhir >= 60) $index = "BC";
      elseif ($nilaiAkhir >= 50) $index = "C";
      elseif ($nilaiAkhir >= 40) $index = "D";
      else $index = "E";

      echo "<table>
            <tr><th>Nama Mahasiswa</th><td>$nama</td></tr>
            <tr><th>Nilai Kehadiran</th><td>$kehadiran</td></tr>
            <tr><th>Nilai Tugas</th><td>$tugas</td></tr>
            <tr><th>Nilai UTS</th><td>$uts</td></tr>
            <tr><th>Nilai UAS</th><td>$uas</td></tr>
            <tr><th>Nilai Akhir</th><td>" . number_format($nilaiAkhir, 2) . "</td></tr>
            <tr><th>Nilai Huruf</th><td>$index</td></tr>
          </table>";
    }
    ?>
  </div>

</body>

</html>