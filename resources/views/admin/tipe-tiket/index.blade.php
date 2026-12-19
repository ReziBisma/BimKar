<x-layouts.admin title="Manajemen Tipe Tiket">

    @if (session('success') || session('error') || $errors->any())
        <div class="toast toast-bottom toast-center z-50">
            @if (session('success'))
                <div class="alert alert-success">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error">
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @foreach ($errors->all() as $error)
                <div class="alert alert-error">
                    <span>{{ $error }}</span>
                </div>
            @endforeach
        </div>

        <script>
            setTimeout(() => {
                document.querySelectorAll('.toast').forEach(el => el.remove())
            }, 4000)
        </script>
    @endif

    <div class="container mx-auto p-10">
        <div class="flex">
            <h1 class="text-3xl font-semibold mb-4">Manajemen Tipe Tiket</h1>
            <button class="btn btn-primary ml-auto" onclick="add_modal.showModal()">Tambah Tipe Tiket</button>
        </div>

        <div class="overflow-x-auto rounded-box bg-white p-5 shadow-xs">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th class="w-1/3">Nama Tipe Tiket</th>
                        <th>Jumlah Tiket</th>
                        <th>Total Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tipeTikets as $index => $tipeTiket)
                        <tr>
                            <th>{{ $index + 1 }}</th>
                            <td>{{ $tipeTiket->nama }}</td>
                            <td>{{ $tipeTiket->tikets_count }}</td>
                            <td>{{ $tipeTiket->tikets_sum_stok ?? 0 }}</td>
                            <td>
                                <a href="{{ route('admin.tipe-tikets.show', $tipeTiket->id) }}"
                                    class="btn btn-sm btn-outline mr-2">Kelola Tiket</a>
                                <button class="btn btn-sm btn-primary mr-2" onclick="openEditModal(this)"
                                    data-id="{{ $tipeTiket->id }}" data-nama="{{ $tipeTiket->nama }}">Edit</button>
                                <button class="btn btn-sm bg-red-500 text-white" onclick="openDeleteModal(this)"
                                    data-id="{{ $tipeTiket->id }}" data-nama="{{ $tipeTiket->nama }}">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Belum ada tipe tiket.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Modal -->
    <dialog id="add_modal" class="modal">
        <form method="POST" action="{{ route('admin.tipe-tikets.store') }}" class="modal-box">
            @csrf
            <h3 class="text-lg font-bold mb-4">Tambah Tipe Tiket</h3>
            <div class="form-control w-full mb-4">
                <label class="label mb-2">
                    <span class="label-text">Nama Tipe Tiket</span>
                </label>
                <input type="text" placeholder="Contoh: VIP, Early Bird"
                    class="input input-bordered w-full" name="nama" required />
            </div>
            <div class="modal-action">
                <button class="btn btn-primary" type="submit">Simpan</button>
                <button class="btn" onclick="add_modal.close()" type="reset">Batal</button>
            </div>
        </form>
    </dialog>

    <!-- Edit Modal -->
    <dialog id="edit_modal" class="modal">
        <form method="POST" class="modal-box">
            @csrf
            @method('PUT')

            <h3 class="text-lg font-bold mb-4">Edit Tipe Tiket</h3>
            <div class="form-control w-full mb-4">
                <label class="label mb-2">
                    <span class="label-text">Nama Tipe Tiket</span>
                </label>
                <input type="text" placeholder="Masukkan nama tipe tiket"
                    class="input input-bordered w-full" id="edit_nama" name="nama" required />
            </div>
            <div class="modal-action">
                <button class="btn btn-primary" type="submit">Simpan</button>
                <button class="btn" onclick="edit_modal.close()" type="reset">Batal</button>
            </div>
        </form>
    </dialog>

    <!-- Delete Modal -->
    <dialog id="delete_modal" class="modal">
        <form method="POST" class="modal-box">
            @csrf
            @method('DELETE')

            <h3 class="text-lg font-bold mb-4">Hapus Tipe Tiket</h3>
            <p>Apakah Anda yakin ingin menghapus tipe tiket <strong id="delete_nama"></strong>?</p>
            <div class="modal-action">
                <button class="btn btn-error text-white" type="submit">Hapus</button>
                <button class="btn" onclick="delete_modal.close()" type="reset">Batal</button>
            </div>
        </form>
    </dialog>

    <script>
        function openEditModal(button) {
            const id = button.dataset.id;
            const form = document.querySelector('#edit_modal form');

            document.getElementById('edit_nama').value = button.dataset.nama;
            form.action = `/admin/tipe-tikets/${id}`;

            edit_modal.showModal();
        }

        function openDeleteModal(button) {
            const id = button.dataset.id;
            const form = document.querySelector('#delete_modal form');

            document.getElementById('delete_nama').textContent = button.dataset.nama;
            form.action = `/admin/tipe-tikets/${id}`;

            delete_modal.showModal();
        }
    </script>

</x-layouts.admin>