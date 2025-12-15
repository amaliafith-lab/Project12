<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Input Data Mahasiswa</title>

    <style>
        body {
            background-color: #ffeef5;
            font-family: Arial, sans-serif;
            color: #444;
            padding: 20px;
            margin: 0;
        }

        h2 {
            color: #d46a8c;
            text-align: center;
            margin-bottom: 20px;
            font-size: 26px;
        }

        form {
            background: #fff;
            width: 90%;
            max-width: 550px;
            margin: auto;
            padding: 25px 30px;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(255, 182, 193, 0.4);
            border: 2px solid #f8cadd;
        }

        .field {
            margin-bottom: 18px;
            text-align: left;
            width: 100%;
        }

        .field label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #d46a8c;
        }

        input[type="text"],
        input[type="textarea"],
        input[type="date"],
        input[type="number"],
        input[type="email"],
        input[type="password"],
        select,
        textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #f5b5ca;
            border-radius: 8px;
            background-color: #fff7fb;
            margin-top: 5px;
            font-size: 15px;
        }

        input[type="radio"],
        input[type="checkbox"] {
            margin: 5px 8px 5px 0;
            transform: scale(1.1);
        }

        input[type="submit"] {
            background-color: #ff9ac2;
            border: none;
            padding: 13px;
            width: 60%;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            color: white;
            display: block;
            margin: 20px auto 0 auto;
            font-size: 16px;
            transition: 0.2s;
        }

        input[type="submit"]:hover {
            background-color: #ff7aa9;
        }

        /* ------------------- RESPONSIVE ------------------- */

        /* Tablet */
        @media (max-width: 768px) {
            h2 {
                font-size: 22px;
            }

            form {
                padding: 20px;
            }

            input, select, textarea {
                font-size: 14px;
            }

            input[type="submit"] {
                width: 70%;
            }
        }

        /* HP */
        @media (max-width: 480px) {
            body {
                padding: 10px;
            }

            h2 {
                font-size: 20px;
            }

            form {
                padding: 18px;
                border-radius: 10px;
            }

            .field label {
                font-size: 14px;
            }

            input, select, textarea {
                font-size: 14px;
                padding: 10px;
            }

            input[type="submit"] {
                width: 90%;
                padding: 12px;
                font-size: 15px;
            }
        }
    </style>
</head>

<body>
    <h2>Form Input Mahasiswa</h2>

    <form action="simpanDataMhs.php" method="POST">

        <div class="field">
            <label>NIM:</label>
            <input type="text" name="nim" required>
        </div>

        <div class="field">
            <label>Nama:</label>
            <input type="text" name="nama" required>
        </div>

        <div class="field">
            <label>Tempat Lahir:</label>
            <input type="text" name="tempatLahir" required>
        </div>

        <div class="field">
            <label>Tanggal Lahir:</label>
            <input type="date" name="tanggalLahir" required>
        </div>

        <div class="field">
            <label>Jumlah Saudara:</label>
            <input type="number" name="jmlSaudara" required>
        </div>

        <div class="field">
            <label>Alamat:</label>
            <textarea rows="5" name="alamat"></textarea>
        </div>

        <div class="field">
            <label>Kota:</label>
            <select name="kota">
                <option>Semarang</option>
                <option>Solo</option>
                <option>Brebes</option>
                <option>Kudus</option>
                <option>Demak</option>
                <option>Salatiga</option>
            </select>
        </div>

        <div class="field">
            <label>Jenis Kelamin:</label>
            <div style="text-align:center;">
                <input type="radio" name="jk" value="L" required> Laki-laki
                <input type="radio" name="jk" value="P" required> Perempuan
            </div>
        </div>

        <div class="field">
            <label>Status:</label>
            <div style="text-align:center;">
                <input type="radio" name="statusKeluarga" value="K" required> Kawin
                <input type="radio" name="statusKeluarga" value="B" required> Belum Kawin
            </div>
        </div>

        <div class="field">
            <label>Hobi (boleh lebih dari satu):</label>
            <div style="text-align:left;">
                <input type="checkbox" name="hobi[]" value="Membaca"> Membaca <br>
                <input type="checkbox" name="hobi[]" value="Olahraga"> Olahraga <br>
                <input type="checkbox" name="hobi[]" value="Musik"> Musik <br>
                <input type="checkbox" name="hobi[]" value="Traveling"> Traveling
            </div>
        </div>

        <div class="field">
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>

        <div class="field">
            <label>Password:</label>
            <input type="password" name="password" required>
        </div>

        <input type="submit" value="Simpan">

    </form>
</body>
</html>
