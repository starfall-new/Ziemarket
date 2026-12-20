@extends('templates.layoutApp')

@push('style')
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/css/tabulator_bootstrap5.min.css"
        crossorigin="anonymous" />
@endpush

@section('content')
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Categories</h1>
                </div>
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Categories</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content Header-->

    <!--begin::App Content-->
    <div class="app-content">
        <!--begin::Container-->
        <div class="container-fluid">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div id="ajax-alert"></div>

            <!--begin::Row-->
            <div class="row">
                <div class="col-12">
                    <!--begin::Card-->
                    <div class="card">
                        <div class="card-header">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#createCategoryModal">
                                <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>
                                CATEGORY
                            </button>
                            <div class="card-tools">
                                <div class="input-group input-group-sm" style="width: 16rem">
                                    <span class="input-group-text">
                                        <i class="bi bi-search" aria-hidden="true"></i>
                                    </span>
                                    <input id="table-filter" type="search" class="form-control"
                                        placeholder="Filter rows&hellip;" aria-label="Filter rows" />
                                </div>
                            </div>
                        </div>
                        <!-- /.card-header -->

                        <div class="card-body">
                            <div class="d-flex gap-2 mb-3">
                                <button id="export-csv" type="button" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-filetype-csv me-1" aria-hidden="true"></i>
                                    Export CSV
                                </button>
                                <button id="export-json" type="button" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-filetype-json me-1" aria-hidden="true"></i>
                                    Export JSON
                                </button>
                                <button id="print-table" type="button" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-printer me-1" aria-hidden="true"></i>
                                    Print
                                </button>
                            </div>

                            <div id="category-table" aria-label="Categories"></div>
                            <div id="table-pagination" class="d-flex flex-wrap gap-2 justify-content-end mt-2"></div>
                        </div>
                        <!-- /.card-body -->

                        <div class="card-footer">Master Data Categories</div>
                        <!-- /.card-footer -->
                    </div>
                    <!--end::Card-->
                </div>
                <!-- /.col -->
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content-->
@endsection

@section('modal')
    @include('categories.modal')
@endsection

@push('script')
    <script
        src="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/js/tabulator.min.js"
        crossorigin="anonymous">
    </script>
    <script>
        let categoryTable;

        function showCategoryAlert(message, type = 'success') {
            const container = document.getElementById('ajax-alert');
            container.innerHTML = `
                <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `;
        }

        function editCategory(id) {
            const row = categoryTable.getRow(id);
            if (!row) return;

            const data = row.getData();
            const form = document.getElementById('editCategoryForm');
            form.action = "{{ url('categories') }}/" + id;
            document.getElementById('edit-category-name').value = data.name ?? '';
            document.getElementById('edit-category-description').value = data.description ?? '';

            const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('editCategoryModal'));
            modal.show();
        }

        function deleteCategory(id) {
            if (!confirm('Apakah Anda yakin ingin menghapus kategori ini?')) {
                return;
            }

            fetch("{{ url('categories') }}/" + id, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
            })
                .then(async (response) => {
                    const result = await response.json().catch(() => ({}));
                    if (response.ok) {
                        categoryTable.setData();
                        showCategoryAlert(result.message || 'Kategori berhasil dihapus.', 'success');
                    } else {
                        showCategoryAlert(result.message || 'Gagal menghapus kategori.', 'danger');
                    }
                })
                .catch(() => {
                    showCategoryAlert('Terjadi kesalahan saat menghapus kategori.', 'danger');
                });
        }

        document.addEventListener('DOMContentLoaded', () => {
            categoryTable = new Tabulator('#category-table', {
                ajaxURL: "{{ route('categories.api') }}",
                layout: 'fitColumns',
                filterMode: 'local',
                pagination: 'local',
                paginationElement: document.getElementById('table-pagination'),
                paginationSize: 10,
                paginationSizeSelector: [10, 25, 50, 100],
                movableColumns: true,
                placeholder: 'Belum ada data kategori.',
                columns: [
                    {
                        title: 'ID',
                        field: 'id',
                        width: 80,
                        headerSort: true,
                    },
                    {
                        title: 'Category Name',
                        field: 'name',
                    },
                    {
                        title: 'Slug',
                        field: 'slug',
                    },
                    {
                        title: 'Description',
                        field: 'description',
                    },
                    {
                        title: 'Aksi',
                        field: 'id',
                        formatter: function(cell) {
                            const id = cell.getValue();
                            return `
                                <button type="button" onclick="editCategory(${id})" class="btn btn-sm btn-success me-1">Edit</button>
                                <button type="button" onclick="deleteCategory(${id})" class="btn btn-sm btn-danger">Hapus</button>
                            `;
                        },
                        headerSort: false,
                        width: 180,
                        hozAlign: 'center',
                    },
                ],
            });

            categoryTable.on('tableBuilt', () => {
                const grid = document.getElementById('category-table');
                grid.removeAttribute('aria-owns');
                grid.querySelector('.tabulator-tableholder').setAttribute('role', 'rowgroup');
                grid.querySelector('.tabulator-table').setAttribute('role', 'presentation');
            });

            categoryTable.on('renderComplete', () => {
                document.querySelectorAll('#table-pagination button').forEach((button) => {
                    button.classList.add('btn', 'btn-sm', 'btn-outline-secondary');
                });
            });

            document.getElementById('table-filter').addEventListener('input', (e) => {
                const value = e.target.value;
                if (value) {
                    categoryTable.setFilter([
                        [
                            { field: 'name', type: 'like', value: value },
                            { field: 'slug', type: 'like', value: value },
                            { field: 'description', type: 'like', value: value },
                        ],
                    ]);
                } else {
                    categoryTable.clearFilter();
                }
            });

            document
                .getElementById('export-csv')
                .addEventListener('click', () => categoryTable.download('csv', 'categories.csv'));
            document
                .getElementById('export-json')
                .addEventListener('click', () => categoryTable.download('json', 'categories.json'));
            document
                .getElementById('print-table')
                .addEventListener('click', () => categoryTable.print(false, true));
        });
    </script>
@endpush
