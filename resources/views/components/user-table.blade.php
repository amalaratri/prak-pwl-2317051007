<style>
  /* Terapkan Poppins untuk tabel */
  .custom-table {
    font-family: 'Poppins', sans-serif;
    border-radius: 10px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .custom-table:hover {
    transform: scale(1.02);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  }

  /* Opsional: agar header tabel lebih tegas */
  .custom-table thead th {
    font-weight: 500;
    background-color: #d7a7ea;
    color: white;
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
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    @forelse ($users as $user)
      <tr>
        <td>{{ $user->id }}</td>
        <td>{{ $user->nama }}</td>
        <td>{{ $user->nim }}</td>
        <td>{{ $user->nama_kelas }}</td>
        <td>
          <a href="{{ route('user.edit', $user->id) }}" class="btn btn-warning btn-sm me-2">
            <i class="bi bi-pencil-square"></i> Edit
          </a>
          <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $user->id }}">
            <i class="bi bi-trash"></i> Delete
          </button>
        </td>
      </tr>

      <!-- Modal Konfirmasi Delete -->
      <div class="modal fade" id="deleteModal{{ $user->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $user->id }}" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="deleteModalLabel{{ $user->id }}">
                <i class="bi bi-exclamation-triangle text-warning"></i> Konfirmasi Hapus
              </h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              Apakah Anda yakin ingin menghapus pengguna <strong>{{ $user->nama }}</strong>?
              <br><small class="text-muted">Tindakan ini tidak dapat dibatalkan.</small>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
              <form action="{{ route('user.destroy', $user->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                  <i class="bi bi-trash"></i> Hapus
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    @empty
      <tr>
        <td colspan="5" class="text-center text-muted">Belum ada data</td>
      </tr>
    @endforelse
  </tbody>
</table>
