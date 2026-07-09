<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Member Management Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 30px 15px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .page-header {
            text-align: center;
            color: #ffffff;
            margin-bottom: 40px;
            animation: slideDown 0.6s ease;
        }

        .page-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .page-header p {
            font-size: 1.1rem;
            opacity: 0.95;
        }

        .form-container, .table-container {
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
        }

        .form-container:hover, .table-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 70px rgba(0,0,0,0.2);
        }

        .form-container {
            padding: 35px;
        }

        .table-container {
            padding: 35px;
            margin-top: 30px;
        }

        .form-header {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #667eea;
        }

        .form-header i {
            font-size: 1.8rem;
            color: #667eea;
            margin-right: 15px;
        }

        .form-header h4 {
            margin: 0;
            color: #2d3748;
            font-weight: 600;
            font-size: 1.5rem;
        }

        .table-header {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid #667eea;
        }

        .table-header i {
            font-size: 1.8rem;
            color: #667eea;
            margin-right: 15px;
        }

        .table-header h4 {
            margin: 0;
            color: #2d3748;
            font-weight: 600;
            font-size: 1.3rem;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            color: #4a5568;
            font-weight: 600;
            margin-bottom: 8px;
            display: block;
            font-size: 0.95rem;
        }

        .form-control {
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px 15px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            outline: none;
        }

        .form-control::placeholder {
            color: #cbd5e0;
        }

        textarea.form-control {
            resize: vertical;
        }

        .button-group {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 30px;
        }

        .btn-save {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
            color: white;
            text-decoration: none;
        }

        .btn-reset {
            background: #f0f4f8;
            color: #4a5568;
            border: 2px solid #e2e8f0;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-reset:hover {
            background: #e2e8f0;
            border-color: #cbd5e0;
            color: #2d3748;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .table thead th {
            color: white;
            font-weight: 600;
            border: none;
            padding: 18px 12px;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid #e2e8f0;
        }

        .table tbody tr:hover {
            background: #f7fafc;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.05);
        }

        .table tbody td {
            padding: 16px 12px;
            vertical-align: middle;
            color: #2d3748;
        }

        .member-id {
            color: #667eea;
            font-weight: 700;
            font-size: 0.95rem;
        }

        .member-email {
            color: #4a5568;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }

        .member-phone {
            color: #a0aec0;
            font-size: 0.85rem;
        }

        .btn-delete {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.85rem;
            box-shadow: 0 2px 8px rgba(245, 87, 108, 0.3);
        }

        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(245, 87, 108, 0.4);
            color: white;
            text-decoration: none;
        }

        .btn-edit {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.85rem;
            box-shadow: 0 2px 8px rgba(79, 172, 254, 0.3);
            margin-right: 5px;
        }

        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(79, 172, 254, 0.4);
            color: white;
            text-decoration: none;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #a0aec0;
        }

        .empty-state i {
            font-size: 3rem;
            color: #cbd5e0;
            margin-bottom: 15px;
            display: block;
        }

        .alert {
            border: none;
            border-radius: 10px;
            margin-bottom: 30px;
            animation: slideDown 0.4s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .alert-success {
            background: linear-gradient(135deg, #56ab2f 0%, #a8e063 100%);
            color: white;
        }

        .alert-success .btn-close {
            filter: invert(1) brightness(1.5);
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 1.8rem;
            }

            .form-container, .table-container {
                padding: 25px;
            }

            .button-group {
                flex-direction: column-reverse;
            }

            .btn-save, .btn-reset {
                width: 100%;
            }

            .table {
                font-size: 0.85rem;
            }

            .table thead th {
                padding: 12px 8px;
            }

            .table tbody td {
                padding: 12px 8px;
            }
        }
    </style>
</head>
<body>

<div class="container-lg">
    <!-- Page Header -->
    <div class="page-header">
        <h1><i class="fas fa-users"></i> Member Management</h1>
        <p>Kelola data member dengan mudah dan efisien</p>
    </div>

    <!-- Success Alert -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <strong>Berhasil!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <!-- Form Input -->
        <div class="col-lg-5 col-xl-4">
            <div class="form-container">
                <div class="form-header">
                    <i class="fas fa-edit"></i>
                    <h4>Form Input Member</h4>
                </div>
                
                <form action="{{ route('web.member.store') }}" method="POST" novalidate>
                    @csrf
                    
                    <div class="form-group">
                        <label for="id_member"><i class="fas fa-id-card"></i> ID Member</label>
                        <input type="text" id="id_member" name="id_member" class="form-control" placeholder="M001" required>
                    </div>

                    <div class="form-group">
                        <label for="nama"><i class="fas fa-user"></i> Nama</label>
                        <input type="text" id="nama" name="nama" class="form-control" placeholder="FAHRA RAGITA" required>
                    </div>

                    <div class="form-group">
                        <label for="alamat"><i class="fas fa-map-marker-alt"></i> Alamat</label>
                        <textarea id="alamat" name="alamat" class="form-control" rows="2" placeholder="Jln Dipatiukur 112-114"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="kota"><i class="fas fa-city"></i> Kota</label>
                        <input type="text" id="kota" name="kota" class="form-control" placeholder="Bandung">
                    </div>

                    <div class="form-group">
                        <label for="kodepos"><i class="fas fa-envelope"></i> Kodepos</label>
                        <input type="text" id="kodepos" name="kodepos" class="form-control" placeholder="40132">
                    </div>

                    <div class="form-group">
                        <label for="email"><i class="fas fa-envelope"></i> Email</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="fahraragita@gmail.com" required>
                    </div>

                    <div class="form-group">
                        <label for="hp"><i class="fas fa-phone"></i> No. HP</label>
                        <input type="text" id="hp" name="hp" class="form-control" placeholder="08123456789">
                    </div>

                    <div class="button-group">
                        <button type="reset" class="btn btn-reset">
                            <i class="fas fa-redo me-2"></i>Reset
                        </button>
                        <button type="submit" class="btn btn-save">
                            <i class="fas fa-save me-2"></i>Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Data Table -->
        <div class="col-lg-7 col-xl-8">
            <div class="table-container">
                <div class="table-header">
                    <i class="fas fa-table"></i>
                    <h4>Data Master Member</h4>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">ID / NIM</th>
                                <th width="25%">Nama</th>
                                <th width="35%">Kontak / Email</th>
                                <th width="15%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($members as $index => $item)
                                <tr>
                                    <td>
                                        <span class="badge bg-light text-dark">{{ $index + 1 }}</span>
                                    </td>
                                    <td>
                                        <span class="member-id">{{ $item->id_member }}</span>
                                    </td>
                                    <td>
                                        <strong>{{ $item->nama }}</strong>
                                    </td>
                                    <td>
                                        <div class="member-email">
                                            <i class="fas fa-envelope"></i> {{ $item->email }}
                                        </div>
                                        <div class="member-phone">
                                            <i class="fas fa-phone"></i> {{ $item->hp ?? '-' }}
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-edit" onclick="editMember({ $item->id }}, '{{ route('web.member.edit', $item->id) }}')">
                                            <i class="fas fa-edit me-1"></i>Edit
                                        </button>
                                        <form action="{{ route('web.member.destroy', $item->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-delete" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                <i class="fas fa-trash-alt me-1"></i>Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        <div class="empty-state">
                                            <i class="fas fa-inbox"></i>
                                            <p>Belum ada data member di database.</p>
                                            <small class="text-muted">Mulai dengan menambahkan data member melalui form di sebelah kiri</small>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Member Modal -->
<div class="modal fade" id="editMemberModal" tabindex="-1" aria-labelledby="editMemberModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                <h5 class="modal-title" id="editMemberModalLabel" style="color: white;">
                    <i class="fas fa-edit me-2"></i>Edit Data Member
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="padding: 25px;">
                <form id="editForm" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label for="edit_id_member"><i class="fas fa-id-card"></i> ID Member</label>
                        <input type="text" id="edit_id_member" name="id_member" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="edit_nama"><i class="fas fa-user"></i> Nama</label>
                        <input type="text" id="edit_nama" name="nama" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="edit_alamat"><i class="fas fa-map-marker-alt"></i> Alamat</label>
                        <textarea id="edit_alamat" name="alamat" class="form-control" rows="2"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="edit_kota"><i class="fas fa-city"></i> Kota</label>
                        <input type="text" id="edit_kota" name="kota" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="edit_kodepos"><i class="fas fa-envelope"></i> Kodepos</label>
                        <input type="text" id="edit_kodepos" name="kodepos" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="edit_email"><i class="fas fa-envelope"></i> Email</label>
                        <input type="email" id="edit_email" name="email" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="edit_hp"><i class="fas fa-phone"></i> No. HP</label>
                        <input type="text" id="edit_hp" name="hp" class="form-control">
                    </div>

                    <div class="button-group" style="margin-top: 25px; margin-bottom: 0;">
                        <button type="button" class="btn btn-reset" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Batal
                        </button>
                        <button type="submit" class="btn btn-save">
                            <i class="fas fa-save me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function editMember(id, editUrl) {
        // Fetch member data
        fetch(editUrl, {
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
            }
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok: ' + response.statusText);
                }
                return response.json();
            })
            .then(data => {
                // Populate form with data
                document.getElementById('edit_id_member').value = data.id_member || '';
                document.getElementById('edit_nama').value = data.nama || '';
                document.getElementById('edit_alamat').value = data.alamat || '';
                document.getElementById('edit_kota').value = data.kota || '';
                document.getElementById('edit_kodepos').value = data.kodepos || '';
                document.getElementById('edit_email').value = data.email || '';
                document.getElementById('edit_hp').value = data.hp || '';
                
                // Set form action to update route
                document.getElementById('editForm').action = '{{ url("/member") }}/' + id;
                
                // Show modal
                var modal = new bootstrap.Modal(document.getElementById('editMemberModal'));
                modal.show();
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat memuat data: ' + error.message);
            });
    }
</script>
</body>
</html>