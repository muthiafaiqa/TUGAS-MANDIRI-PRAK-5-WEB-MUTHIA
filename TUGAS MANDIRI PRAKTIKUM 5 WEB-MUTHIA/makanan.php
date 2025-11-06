<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Makanan Khas Sulawesi Selatan</title>
    <link rel="stylesheet" href="modul4.css">
</head>
<body>
    <header>
        <div class="header-left">Makanan Khas</div>
        <div class="header-right">Hi, <?php echo $_SESSION['username']; ?></div>
    </header>

   
    <form id="food-form"> 
        <h2>Tambah Makanan Khas</h2> 

        <label for="food-name">Nama Makanan:</label> 
        <input type="text" id="food-name" name="food-name" placeholder="Masukkan nama makanan..."> 

        <label for="food-desc">Deskripsi Makanan:</label> 
        <input type="text" id="food-desc" name="food-desc" placeholder="Masukkan deskripsi makanan...">

        <label for="food-image">Gambar Makanan:</label> 
        <input type="file" id="food-image" name="food-image"> 

        <div class="add-button"> 
            <button type="submit" id="submit-btn">Tambah</button> 
        </div> 
    </form>

    <div class="container">
        <aside class="sidebar">
            <nav>
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="makanan.php" class="active">Makanan Khas</a></li>
                    <li><a href="#">Objek Wisata</a></li>
                    <li><a href="logout.php">Keluar</a></li>
                </ul>
            </nav>
        </aside>

        <section class="content">
            <h1>Daftar Makanan Khas Sulawesi Selatan</h1>         

            <table id="food-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Makanan</th>
                        <th>Gambar</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Coto Makassar</td>
                        <td><img src="https://statics.indozone.news/local/6298ba2978ddc.jpg" alt="Coto Makassar" width="100"></td>
                        <td>Hidangan sup tradisional khas Makassar, terbuat dari daging sapi dan rempah khas.</td>
                        <td>
                            <button class="edit-btn" onclick="editRow(this)">Edit</button>
                            <button class="delete-btn" onclick="deleteRow(this)">Hapus</button>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Pallubasa</td>
                        <td><img src="https://cdn.idntimes.com/content-images/community/2024/02/img-20240201-100951-f735814a69b05bf6c3f2128fff475c96_600x400.jpg" alt="Pallubasa" width="100"></td>
                        <td>Makanan khas Makassar, mirip dengan Coto Makassar namun dengan tambahan kelapa parut.</td>
                        <td>
                            <button class="edit-btn" onclick="editRow(this)">Edit</button>
                            <button class="delete-btn" onclick="deleteRow(this)">Hapus</button>
                        </td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Pisang Ijo</td>
                        <td><img src="https://statics.indozone.news/content/2022/07/05/Ens88El/resep-es-pisang-ijo-khas-makassar-yang-enak-dan-segar-gampang97_700.jpg" alt="Pisang Ijo" width="100"></td>
                        <td>Hidangan penutup berbahan dasar pisang yang dibalut dengan adonan tepung berwarna hijau.</td>
                        <td>
                            <button class="edit-btn" onclick="editRow(this)">Edit</button>
                            <button class="delete-btn" onclick="deleteRow(this)">Hapus</button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <br>
            
            <a href="dashboard.php" class="btn-back"> Kembali ke Dashboard</a>
        </section>
    </div>

    <footer> 2025 Praktikum Web 5 — Muthia</footer>

    <script>
        let editingRow = null; 
        const foodForm = document.getElementById('food-form'); 
        const foodTable = document.getElementById('food-table').getElementsByTagName('tbody')[0]; 
        const submitBtn = document.getElementById('submit-btn');

        foodForm.addEventListener('submit', function(e){  
            e.preventDefault(); 

            const foodName = document.getElementById('food-name').value; 
            const foodDesc = document.getElementById('food-desc').value; 
            const foodImage = document.getElementById('food-image').files[0]; 

            if (!foodName || !foodDesc || !foodImage) {
                alert("Nama, Deskripsi, dan Gambar harus diisi.");
                return;
            }

            if (editingRow) {
                editingRow.cells[1].textContent = foodName;
                editingRow.cells[3].textContent = foodDesc;

                const reader = new FileReader();
                reader.onload = function(e) {
                    editingRow.cells[2].innerHTML = `<img src="${e.target.result}" alt="${foodName}" width="100">`;
                };
                reader.readAsDataURL(foodImage);

                editingRow = null;
                submitBtn.textContent = "Tambah";
                foodForm.reset();
            } else {
                const newRow = foodTable.insertRow();
                const cellNo = newRow.insertCell(0);
                const cellName = newRow.insertCell(1);
                const cellImage = newRow.insertCell(2);
                const cellDesc = newRow.insertCell(3);
                const cellAction = newRow.insertCell(4);

                cellNo.textContent = foodTable.rows.length;
                cellName.textContent = foodName;

                const reader = new FileReader();
                reader.onload = function(e) {
                    cellImage.innerHTML = `<img src="${e.target.result}" alt="${foodName}" width="100">`;
                };
                reader.readAsDataURL(foodImage);

                cellDesc.textContent = foodDesc;
                cellAction.innerHTML = `
                    <button class="edit-btn" onclick="editRow(this)">Edit</button>
                    <button class="delete-btn" onclick="deleteRow(this)">Hapus</button>
                `;

                foodForm.reset();
            }
        });

        function deleteRow(button){ 
            if (!confirm("Apakah Anda yakin ingin menghapus data ini?")) {
                return;
            }

            const row = button.parentElement.parentElement; 
            row.parentElement.removeChild(row); 

            const rows = foodTable.rows; 
            for (let i = 0; i < rows.length; i++) { 
                rows[i].cells[0].textContent = i + 1;                     
            }  
        }

        function editRow(button) {
            const row = button.parentElement.parentElement;
            editingRow = row;

            document.getElementById('food-name').value = row.cells[1].textContent;
            document.getElementById('food-desc').value = row.cells[3].textContent;

            submitBtn.textContent = "Simpan";
        }
    </script>
</body>
</html>
