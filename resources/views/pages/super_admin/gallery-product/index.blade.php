@extends('layouts.super_admin')
@section('title','Super Admin - Product Gallery')

@section('content')
<div class="section-content section-dashboard-home" data-aos="fade-up">
    <div class="container-fluid">
        <div class="dashboard-heading">
            <h2 class="dashboard-title">Gallery</h2>
            <p class="dashboard-subtitle">
                List of Gallerys
            </p>
        </div>
        <div class="dashboard-content">
            <div class="row">
                <a href="{{route('gallery-product.create')}}" class="btn btn-primary mb-3">+ Tambah Gallery Baru</a>
                <div class="col-md-12">
                    <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true">All</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="pills-trashed-tab" data-toggle="pill" href="#pills-trashed" role="tab" aria-controls="pills-trashed" aria-selected="false">Trashed</a>
                        </li>
                    </ul>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                            <div class="card">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover scroll-horizontal-vertical w-100" id="crudTable">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Product</th>
                                                    <th>Photo</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-trashed" role="tabpanel" aria-labelledby="pills-trashed-tab">
                            <div class="card">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover scroll-horizontal-vertical w-100" id="trashedTable">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Product</th>
                                                    <th>Photo</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('prepend-script')
<div class="modal modal-danger fade" tabindex="-1" id="delete_modal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><i class="ti-trash"></i> Hapus Data</h4>
            </div>
            <div class="modal-body">
                Kamu yakin untuk menghapus data ini?
            </div>
            <div class="modal-footer">
                <form action="{{url('super-admin/gallery-product/force-delete/')}}" id="delete_form" method="POST">
                    @method('DELETE')
                    @csrf
                    <input type="submit" class="btn btn-danger pull-right delete-confirm" value="Hapus">
                </form>
                <button type="button" class="btn btn-default pull-right" data-dismiss="modal">Batal
                </button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
@endpush

@push('addon-script')
<script type="text/javascript">
    $('document').ready(function() {
        let currentDataTable = null;
        let deleteFormAction = null;

        function loadTable(galleryStatus)
        {
            // console.log(galleryStatus);

            let tableData = galleryStatus == '#pills-home' ? '#crudTable' : '#trashedTable';
            let currentUrl =  galleryStatus == '#pills-home' ? '{!! url()->current() !!}' : "{{url('/super-admin/gallery-product?gallery-product_status=trash')}}";

            // console.log(currentUrl);

            currentDataTable = $(tableData).DataTable({
                destroy: true, // menghancurkan instance lama dan menggantinya dengan yang baru
                processing: true,
                serverSide: true,
                ordering: true,
                ajax: {
                    // url: "{{route('gallery-product.index')}}"
                    // url: '{!! url()->current() !!}'
                    url: currentUrl
                },
                columns: [
                    {
                        data: 'DT_RowIndex', 
                        name: 'DT_RowIndex', 
                        orderable: false, 
                        searchable: false
                    },
                    {name: 'product', data: 'product.name'},
                    {name: 'photo', data: 'photo'},
                    {
                        name: 'action',
                        data: 'action',
                        orderable: false,
                        searchable: false,
                        width: '15%'
                    }
                ]
            });
        }

        let galleryStatus = '#pills-home';

        loadTable(galleryStatus);

        $('body').on('click','.nav-link',function() {
            galleryStatus = $(this).attr('href');
            loadTable(galleryStatus);
        });

        $('body').on('click','.delete-gallery-product',function(e) {
            e.preventDefault();
            var form = $('#delete_form')[0];

            if (!deleteFormAction) {
                // Save form action initial value
                deleteFormAction = form.action;
            }
            
            form.action = deleteFormAction.match(/\/[0-9]+$/) ?
                deleteFormAction.replace(/([0-9]+$)/, $(this).data('id')) :
                deleteFormAction + '/' + $(this).data('id');
            
            $('.modal-backdrop').remove();
            $('body').removeClass('modal-open').css('padding-right', '');

            $('#delete_modal').modal({
                backdrop: 'static',
                keyboard: false
            })
            // $('#delete_modal').modal('show');
        });

        $('body').on('submit','#delete_form',function(e) {
            e.preventDefault();
            let url = $(this).attr('action');
            let token = '{{ csrf_token() }}';
            $('#delete_modal .modal-content').addClass('loading');

            $.ajax({
                url: url,
                type: 'DELETE',
                data: {
                    "_token": token,
                },
                success: function(data) {
                    // console.log(data);
                    $('#delete_modal .modal-content').removeClass('loading');
                    currentDataTable.ajax.reload(null, false);
                    $('#delete_modal').modal('hide');
                },
                error: function(xhr) {
                    $('#delete_modal .modal-content').removeClass('loading');
                    currentDataTable.ajax.reload(null, false);
                    $('#delete_modal').modal('hide');
                    // console.log(xhr.responseText);
                }
            });
        });
    });
</script>
@endpush