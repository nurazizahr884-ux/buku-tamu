@extends('layouts.app')
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f5f7fa;
    }

    .main-contents {
        margin-left: 220px;
        padding: 30px;
    }

    .card {
      background-color: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      margin-bottom: 30px;
    }

    .card h3 {
      margin-top: 0;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }
    table th, table td {
      padding: 12px;
      border: 1px solid #ddd;
      text-align: left;
    }
    table th {
      background-color: #f0f0f0;
    }
    .action-buttons button {
      margin-right: 10px;
      padding: 6px 12px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    .edit-btn {
      background-color: #f39c12;
      color: white;
    }
    .delete-btn {
      background-color: #e74c3c;
      color: white;
    }

      .logo-kanan {
        position: absolute;
        top: 20px;
        right: 30px;
        width: 130px;   
        height: auto;
    }

    .main-content {
          margin-left: 220px;
          padding: 30px;
      }

    .top-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .user-info {
        display: flex;
        align-items: center;
        background: #eee;
        padding: 8px 15px;
        border-radius: 20px;
    }

    .user-info img {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        margin-left: 10px;
    }

            .content-wrapper {
            flex: 1;
            padding: 20px;
        }

        /* Footer */
        footer {
            background-color: #003366;
            color: white;
            text-align: center;
            padding: 12px;
            font-size: 14px;
        }

  </style>
</head>
<body>

 <div class="main-content">
        <div class="top-bar">
            <h1>Dashboard</h1>
            <div class="user-info">
                <img src="{{ asset('icon4.png') }}" class="logo-kanan" alt="Admin Login"></a>
            </div>
        </div>
  </div>

  <div class="main-contents">
    <div class="card">
      <h3>Hello, Admin</h3>
      <p>Selamat datang kembali di dashboard. Berikut adalah daftar data tamu yang telah mengisi form.</p>
    </div>

    <div class="card">
      <h3>Data Tamu</h3>
      <table id="tamu-table">
        <thead>
          <tr>
             <th>Id</th>
            <th>Nama</th>
            <th>Jenis Kelamin</th>
            <th>Instansi</th>
            <th>Keperluan</th>
            <th>Kontak</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <!-- Data akan diisi dengan JavaScript -->
        </tbody>
        <div id="edit-form-container" class="card" style="display: none;">
  <h3>Edit Data Tamu</h3>
  <form id="edit-form">
    <input type="hidden" id="edit-id">
    <label>Nama:</label><br>
    <input type="text" id="edit-nama"><br><br>

    <label>Instansi:</label><br>
    <input type="text" id="edit-instansi"><br><br>

    <label>Keperluan:</label><br>
    <input type="text" id="edit-keperluan"><br><br>

    <label>Kontak:</label><br>
    <input type="text" id="edit-kontak"><br><br>

    <label>Jenis Kelamin:</label><br>
    <select id="edit-jenis_kelamin">
      <option value="Laki-laki">Laki-laki</option>
      <option value="Perempuan">Perempuan</option>
    </select><br><br>

    <button type="submit">Simpan Perubahan</button>
    <button type="button" onclick="batalEdit()">Batal</button>
  </form>
</div>
      </table>
      
<div id="pagination" style="margin-top: 15px;"></div>
    </div>
  </div>

          <div class="content-wrapper">
            @yield('content')
        <footer>
            &copy; {{ date('Y') }} Guest App. All rights reserved.
    </footer>
    </div>


  <script>
    async function loadUserInfo() {
    try {
        const token = localStorage.getItem('access_token');
        if (!token) {
            throw new Error('Token tidak tersedia');
        }

        const response = await fetch('/api/me', {
            headers: {
                'Authorization': 'Bearer ' + token,
                'Accept': 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error('Gagal mengambil data user');
        }

        const user = await response.json();
        document.querySelector('.user-info').innerHTML = `
            <img src="/icon4.png" class="logo-kanan" alt="Admin Login">
            ${user.email}
        `;
    } catch (error) {
        console.error('Gagal memuat data user:', error);
        document.querySelector('.user-info').innerHTML = `
            <img src="/icon4.png" class="logo-kanan" alt="Admin Login">
            <span style="color:red;">(Gagal ambil email)</span>
        `;
    }
}

    loadUserInfo(); 

  let currentPage = 1;

  async function loadTamuData(page = 1) {
    const response = await fetch(`/api/BukuTamu?page=${page}`);
    const result = await response.json();
    const tbody = document.querySelector("#tamu-table tbody");
    tbody.innerHTML = "";

    result.data.forEach(item => {
      const tr = document.createElement("tr");
      const jam = new Date(item.created_at).toLocaleTimeString();

      tr.innerHTML = `
        <td>${item.id}</td>
        <td>${item.nama}</td>
         <td>${item.jenis_kelamin}</td>
        <td>${item.instansi}</td>
        <td>${item.keperluan}</td>
        <td>${item.kontak}</td>
        <td>${item.created_at}</td>
        <td>${jam}</td>
        <td class="action-buttons">
          <button class="edit-btn" onclick="editData(${item.id})">Edit</button>
          <button class="delete-btn" onclick="deleteData(${item.id})">Hapus</button>
        </td>
      `;
      tbody.appendChild(tr);
    });

    renderPagination(result);
  }

  function renderPagination(result) {
  const paginationContainer = document.getElementById("pagination");
  paginationContainer.innerHTML = "";

  const totalPages = result.last_page;
  const currentPage = result.current_page;

  // Tombol Previous
  const prevButton = document.createElement("button");
  prevButton.textContent = "« Prev";
  prevButton.disabled = currentPage === 1;
  prevButton.style.marginRight = "5px";
  prevButton.onclick = () => loadTamuData(currentPage - 1);
  paginationContainer.appendChild(prevButton);

  // Tombol nomor halaman
  for (let i = 1; i <= totalPages; i++) {
    const button = document.createElement("button");
    button.textContent = i;
    button.style.margin = "0 3px";
    button.disabled = i === currentPage;
    button.onclick = () => loadTamuData(i);
    paginationContainer.appendChild(button);
  }

  // Tombol Next
  const nextButton = document.createElement("button");
  nextButton.textContent = "Next »";
  nextButton.disabled = currentPage === totalPages;
  nextButton.style.marginLeft = "5px";
  nextButton.onclick = () => loadTamuData(currentPage + 1);
  paginationContainer.appendChild(nextButton);
}

async function editData(id) {
  const response = await fetch(`/api/BukuTamu/${id}`);
  const result = await response.json();
  const data = result.data;

  // Tampilkan form dan isi data
  document.getElementById("edit-form-container").style.display = "block";
  document.getElementById("edit-id").value = data.id;
  document.getElementById("edit-nama").value = data.nama;
  document.getElementById("edit-instansi").value = data.instansi;
  document.getElementById("edit-keperluan").value = data.keperluan;
  document.getElementById("edit-kontak").value = data.kontak;
  document.getElementById("edit-jenis_kelamin").value = data.jenis_kelamin;
}

function batalEdit() {
  document.getElementById("edit-form-container").style.display = "none";
}

document.getElementById("edit-form").addEventListener("submit", async function(e) {
  e.preventDefault();

  const id = document.getElementById("edit-id").value;
  const data = {
    nama: document.getElementById("edit-nama").value,
    instansi: document.getElementById("edit-instansi").value,
    keperluan: document.getElementById("edit-keperluan").value,
    kontak: document.getElementById("edit-kontak").value,
    jenis_kelamin: document.getElementById("edit-jenis_kelamin").value
  };

  await fetch(`/api/BukuTamu/${id}`, {
    method: "PUT",
    headers: {
      "Content-Type": "application/json",
      "Accept": "application/json"
    },
    body: JSON.stringify(data)
  });

  alert("Data berhasil diupdate!");
  document.getElementById("edit-form-container").style.display = "none";
  loadTamuData(currentPage);
});


  async function deleteData(id) {
    if (confirm("Yakin ingin menghapus data ini?")) {
      await fetch(`/api/BukuTamu/${id}`, {
        method: "DELETE",
        headers: {
          "Accept": "application/json"
        }
      });
      loadTamuData(currentPage);
    }
  }

  loadTamuData();
</script>

</body>

