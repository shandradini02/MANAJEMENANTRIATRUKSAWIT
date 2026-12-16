@extends('layouts.appadmin')

@section('title', 'Data Akun')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="font-weight-bold mb-1">
                <i class="fas fa-users-cog text-success mr-2"></i>
                Data Akun
            </h3>

            <p class="text-muted mb-0">
                Kelola akun pengguna sistem.
            </p>
        </div>

        <a href="{{ route('admin.akun.create') }}"
           class="btn btn-success">

            <i class="fas fa-plus mr-1"></i>
            Tambah Akun

        </a>

    </div>


    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            <i class="fas fa-check-circle mr-2"></i>

            {{ session('success') }}

            <button type="button"
                    class="close"
                    data-dismiss="alert">

                <span>&times;</span>

            </button>

        </div>

    @endif


    @if(session('error'))

        <div class="alert alert-danger alert-dismissible fade show">

            <i class="fas fa-exclamation-circle mr-2"></i>

            {{ session('error') }}

            <button type="button"
                    class="close"
                    data-dismiss="alert">

                <span>&times;</span>

            </button>

        </div>

    @endif


    <div class="card card-success card-outline">

        <div class="card-header">

            <form method="GET"
                  action="{{ route('admin.akun.index') }}">

                <div class="row">

                    <div class="col-md-6 mb-2 mb-md-0">

                        <div class="input-group">

                            <input type="text"
                                   name="search"
                                   class="form-control"
                                   value="{{ request('search') }}"
                                   placeholder="Cari nama atau email...">

                            <div class="input-group-append">

                                <button class="btn btn-success"
                                        type="submit">

                                    <i class="fas fa-search"></i>

                                </button>

                            </div>

                        </div>

                    </div>


                    <div class="col-md-3">

                        <select name="role"
                                class="form-control"
                                onchange="this.form.submit()">

                            <option value="">
                                Semua Role
                            </option>

                            <option value="admin"
                                {{ request('role') == 'admin' ? 'selected' : '' }}>
                                Admin
                            </option>

                            <option value="pegawai"
                                {{ request('role') == 'pegawai' ? 'selected' : '' }}>
                                Pegawai
                            </option>

                        </select>

                    </div>

                </div>

            </form>

        </div>


        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover mb-0">

                    <thead class="bg-light">

                        <tr>

                            <th width="60">
                                #
                            </th>

                            <th>
                                Nama
                            </th>

                            <th>
                                Email
                            </th>

                            <th>
                                Role
                            </th>

                            <th>
                                Dibuat
                            </th>

                            <th width="180"
                                class="text-center">

                                Aksi

                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($users as $user)

                            <tr>

                                <td>
                                    {{ $users->firstItem() + $loop->index }}
                                </td>

                                <td>

                                    <div class="d-flex align-items-center">

                                        <div class="mr-3"
                                             style="
                                                width:40px;
                                                height:40px;
                                                border-radius:50%;
                                                display:flex;
                                                align-items:center;
                                                justify-content:center;
                                                background:#28a745;
                                                color:white;
                                             ">

                                            {{ strtoupper(substr($user->name, 0, 1)) }}

                                        </div>

                                        <div>

                                            <strong>
                                                {{ $user->name }}
                                            </strong>

                                        </div>

                                    </div>

                                </td>

                                <td>
                                    {{ $user->email }}
                                </td>

                                <td>

                                    @if($user->role === 'admin')

                                        <span class="badge badge-success">
                                            <i class="fas fa-user-shield mr-1"></i>
                                            Admin
                                        </span>

                                    @else

                                        <span class="badge badge-primary">
                                            <i class="fas fa-user-tie mr-1"></i>
                                            Pegawai
                                        </span>

                                    @endif

                                </td>

                                <td>
                                    {{ $user->created_at?->format('d/m/Y') }}
                                </td>

                                <td class="text-center">

                                    <a href="{{ route('admin.akun.show', $user->id) }}"
                                       class="btn btn-sm btn-info"
                                       title="Detail">

                                        <i class="fas fa-eye"></i>

                                    </a>


                                    <a href="{{ route('admin.akun.edit', $user->id) }}"
                                       class="btn btn-sm btn-warning"
                                       title="Edit">

                                        <i class="fas fa-edit"></i>

                                    </a>


                                    @if($user->id !== auth()->id())

                                        <form action="{{ route('admin.akun.destroy', $user->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus akun ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    title="Hapus">

                                                <i class="fas fa-trash"></i>

                                            </button>

                                        </form>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6"
                                    class="text-center py-5">

                                    <i class="fas fa-users-slash fa-3x text-muted mb-3"></i>

                                    <h5>
                                        Belum ada data akun
                                    </h5>

                                    <p class="text-muted">
                                        Silakan tambahkan akun baru.
                                    </p>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        @if($users->hasPages())

            <div class="card-footer">

                {{ $users->links() }}

            </div>

        @endif

    </div>

</div>

@endsection