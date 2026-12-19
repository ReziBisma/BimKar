<x-layouts.admin title="Kelola Tiket - {{ $tipeTiket->nama }}">

    @if (session('success') || $errors->any())
        <div class="toast toast-bottom toast-center z-50">
            @if (session('success'))
                <div class="alert alert-success">
                    <span>{{ session('success') }}</span>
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
        <a href="{{ route('admin.tipe-tikets.index') }}" class="btn btn-sm btn-ghost mb-4">&larr; Kembali</a>

        <div class="flex">
            <h1 class="text-3xl font-semibold mb-4">Tiket Tipe: {{ $tipeTiket->nama }}</h1>
            <button class="btn btn-primary ml-auto" onclick="add_ticket_modal.showModal()"
                {{ $events->isEmpty() ? 'disabled' : '' }}>Tambah Tiket</button>
        </div>

        @if ($events->isEmpty())
            <p class="text-sm text-gray-500 mb-4">Semua event sudah memiliki tiket bertipe ini.</p>
        @endif

        <div class="overflow-x-auto rounded-box bg-white p-5 shadow-xs">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th class="w-1/3">Event</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tipeTiket->tikets as $index => $tiket)
                        <tr>
                            <th>{{ $index + 1 }}</th>
                            <td>{{ $tiket->event->judul }}</td>
                            <td>Rp {{ number_format($tiket->harga, 0, ',', '.') }}</td>
                            <td>{{ $tiket->stok }}</td>
                            <td>
                                <button class="btn btn-sm btn-primary mr-2" onclick="openEditModal(this)"
                                    data-id="{{ $tiket->id }}" data-event="{{ $tiket->event->judul }}"
                                    data-harga="{{ (int) $tiket->harga }}" data-stok="{{ $tiket->stok }}">Edit</button>
                                <button class="btn btn-sm bg-red-500 text-white" onclick="openDeleteModal(this)"
                                    data-id="{{ $tiket->id }}" data-event="{{ $tiket->event->judul }}">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Belum ada tiket bertipe ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Ticket Modal -->
    <dialog id="add_ticket_modal" class="modal">
        <form method="POST" action="{{ route('admin.tickets.store') }}" class="modal-box">
            @csrf
            <input type="hidden" name="from" value="tipe-tiket">
            <input type="hidden" name="tipe_tiket_id" value="{{ $tipeTiket->id }}">

            <h3 class="text-lg font-bold mb-4">Tambah Tiket {{ $tipeTiket->nama }}</h3>

            <div class="form-control mb-4">
                <label class="label mb-2">
                    <span class="label-text font-semibold">Event</span>
                </label>
                <select name="event_id" class="select select-bordered w-full" required>
                    <option value="" disabled selected>Pilih Event</option>
                    @foreach ($events as $event)
                        <option value="{{ $event->id }}">{{ $event->judul }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-control mb-4">
                <label class="label mb-2">
                    <span class="label-text font-semibold">Harga</span>
                </label>
                <input type="number" name="harga" min="0" placeholder="Contoh: 50000"
                    class="input input-bordered w-full" required />
            </div>
            <div class="form-control mb-4">
                <label class="label mb-2">
                    <span class="label-text font-semibold">Stok</span>
                </label>
                <input type="number" name="stok" min="0" placeholder="Contoh: 100"
                    class="input input-bordered w-full" required />
            </div>
            <div class="modal-action">
                <button class="btn btn-primary" type="submit">Tambah</button>
                <button class="btn" onclick="add_ticket_modal.close()" type="reset">Batal</button>
            </div>
        </form>
    </dialog>

    <!-- Edit Ticket Modal -->
    <dialog id="edit_ticket_modal" class="modal">
        <form method="POST" class="modal-box">
            @csrf
            @method('PUT')
            <input type="hidden" name="from" value="tipe-tiket">
            <input type="hidden" name="tipe_tiket_id" value="{{ $tipeTiket->id }}">

            <h3 class="text-lg font-bold mb-1">Edit Tiket {{ $tipeTiket->nama }}</h3>
            <p class="text-sm text-gray-500 mb-4">Event: <strong id="edit_event"></strong></p>

            <div class="form-control mb-4">
                <label class="label mb-2">
                    <span class="label-text font-semibold">Harga</span>
                </label>
                <input type="number" name="harga" id="edit_harga" min="0"
                    class="input input-bordered w-full" required />
            </div>
            <div class="form-control mb-4">
                <label class="label mb-2">
                    <span class="label-text font-semibold">Stok</span>
                </label>
                <input type="number" name="stok" id="edit_stok" min="0"
                    class="input input-bordered w-full" required />
            </div>
            <div class="modal-action">
                <button class="btn btn-primary" type="submit">Simpan</button>
                <button class="btn" onclick="edit_ticket_modal.close()" type="reset">Batal</button>
            </div>
        </form>
    </dialog>

    <!-- Delete Ticket Modal -->
    <dialog id="delete_ticket_modal" class="modal">
        <form method="POST" class="modal-box">
            @csrf
            @method('DELETE')
            <input type="hidden" name="from" value="tipe-tiket">

            <h3 class="text-lg font-bold mb-4">Hapus Tiket</h3>
            <p>Apakah Anda yakin ingin menghapus tiket {{ $tipeTiket->nama }} untuk event
                <strong id="delete_event"></strong>?</p>
            <div class="modal-action">
                <button class="btn btn-error text-white" type="submit">Hapus</button>
                <button class="btn" onclick="delete_ticket_modal.close()" type="reset">Batal</button>
            </div>
        </form>
    </dialog>

    <script>
        function openEditModal(button) {
            const form = document.querySelector('#edit_ticket_modal form');

            document.getElementById('edit_event').textContent = button.dataset.event;
            document.getElementById('edit_harga').value = button.dataset.harga;
            document.getElementById('edit_stok').value = button.dataset.stok;
            form.action = `/admin/tickets/${button.dataset.id}`;

            edit_ticket_modal.showModal();
        }

        function openDeleteModal(button) {
            const form = document.querySelector('#delete_ticket_modal form');

            document.getElementById('delete_event').textContent = button.dataset.event;
            form.action = `/admin/tickets/${button.dataset.id}`;

            delete_ticket_modal.showModal();
        }
    </script>

</x-layouts.admin>