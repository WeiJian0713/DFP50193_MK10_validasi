<!DOCTYPE html>
<html>

<head>
    <title>Borang Permohonan Laptop</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h2 class="title">Borang Permohonan Skim Pinjaman Komputer Riba</h2>

        <form class="formBox" action="process.php" method="post">

            <label class="label">Nama Pelajar</label>
            <input type="text" name="nama" class="inputText">

            <label class="label">Nombor Matrik</label>
            <input type="text" name="matrik" class="inputText">

            <label class="label">Umur</label>
            <input type="number" name="umur" class="inputNumber">

            <label class="label">Tarikh Permohonan</label>
            <input type="date" name="tarikh" class="inputDate">

            <label class="label">Program Pengajian</label>
            <select name="program" class="selectBox">
                <option value="">--Sila Pilih--</option>
                <option value="Diploma IT">Diploma IT</option>
                <option value="Diploma Multimedia">Diploma Multimedia</option>
                <option value="Diploma Business">Diploma Business</option>
            </select>

            <br><br>

            <label class="label">Jenis Komputer</label>

            <input type="radio" name="jenis" value="Laptop Asas" class="radioBtn"> Laptop Asas
            <input type="radio" name="jenis" value="Laptop Grafik" class="radioBtn"> Laptop Grafik
            <input type="radio" name="jenis" value="Laptop Programming" class="radioBtn"> Laptop Programming

            <br><br>

            <label class="label">Keperluan Tambahan</label>

            <input type="checkbox" name="tambahan[]" value="Mouse" class="checkBox"> Mouse
            <input type="checkbox" name="tambahan[]" value="Laptop Bag" class="checkBox"> Laptop Bag
            <input type="checkbox" name="tambahan[]" value="External Hard Disk" class="checkBox"> External Hard Disk

            <br><br>

            <label class="label">Alasan Permohonan</label>
            <textarea name="alasan" class="textArea"></textarea>

            <br>

            <input type="submit" value="Hantar Permohonan" class="submitBtn">
            <input type="reset" value="Tetap Semula" class="resetBtn">

        </form>

    </div>

</body>

</html>