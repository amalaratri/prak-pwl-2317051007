<!-- Tambahkan link Google Fonts di <head> -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap" rel="stylesheet">

<style>
  /* Terapkan Poppins untuk tabel */
  .custom-table {
    font-family: 'Poppins', sans-serif;
  }

  /* Opsional: agar header tabel lebih tegas */
  .custom-table thead th {
    font-weight: 500;
  }

  /* Opsional: agar teks baris lebih rapi */
  .custom-table tbody td {
    font-weight: 400;
  }
</style>

<table class="table custom-table table-bordered align-middle">
  <thead>
    <tr>
      <th style="width:72px">ID</th>
      <th>Nama</th>
      <th>NPM</th>
      <th>Kelas</th>
    </tr>
  </thead>
  <tbody>
    @forelse ($users as $user)
      <tr>
        <td>{{ $user->id }}</td>
        <td>{{ $user->nama }}</td>
        <td>{{ $user->nim }}</td>
        <td>{{ $user->nama_kelas }}</td>
      </tr>
    @empty
      <tr>
        <td colspan="4" class="text-center text-muted">Belum ada data</td>
      </tr>
    @endforelse
  </tbody>
</table>
