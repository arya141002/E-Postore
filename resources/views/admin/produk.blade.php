@extends('layouts.layout')
@section('content')
    <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="card-title mb-0">{{ $title }}</h4>
                        <button class="btn btn-primary" data-toggle="modal" data-target="#modalTambah">Tambah Produk</button>
                    </div>
                  <div class="table-responsive">
                    <table class="table table-striped" id="tabelku">
                      <thead>
                        <tr>
                          <th>Product Code</th>
                          <th>Product Name</th>
                          <th>Deskripsi</th>
                          <th>Kategori</th>
                          <th>Stock</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                    </table>
                  </div>
                </div>
              </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalTambah" tabindex="-1" role="dialog" aria-labelledby="modalTambahLabel" aria-hidden="true">
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modalTambahLabel">Tambah Produk</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <!-- Form untuk tambah produk -->
            <form id="formTambahProduk">
              @csrf
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="product_code">Product Code</label>
                    <input type="text" class="form-control" id="product_code" name="product_code" required autofocus>
                    <button class="btn btn-primary" onclick="startScanner()">
                        Scan via Camera
                    </button>

                    <div id="reader" style="width:300px; margin-top:15px;"></div>
                  </div>
                  
                  <div class="form-group">
                    <label for="product_name">Product Name</label>
                    <input type="text" class="form-control" id="product_name" name="product_name" required>
                  </div>
                  <div class="form-group">
                    <label for="description">Description</label>
                    <textarea class="form-control" id="description" name="description" required></textarea>
                  </div>
                  <div class="form-group">
                    <label for="category_id">Category</label>
                    <select class="form-control" id="category_id" name="category_id" required>
                      <option value="">Select Category</option>
                      @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="price">Price</label>
                    <input type="number" class="form-control" id="price" name="price" required min="0">
                  </div>
                  <div class="form-group">
                    <label for="stock">Stock</label>
                    <input type="number" class="form-control" id="stock" name="stock" required min="0">
                  </div>
                  <div class="form-group">
                    <label for="minimum_stock">Minimum Stock</label>
                    <input type="number" class="form-control" id="minimum_stock" name="minimum_stock" required min="0">
                  </div>
                </div>
              </div>
            </form>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary" onclick="saveProduk()">Save Produk</button>
          </div>
        </div>
      </div>
    </div>
    <div class="modal fade" id="modalEdit" tabindex="-1" role="dialog" aria-labelledby="modalEditLabel" aria-hidden="true">
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modalEditLabel">Edit Produk</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <!-- Form untuk edit produk -->
            <form id="formEditProduk">
              @csrf
              @method('PUT')
              <input type="hidden" id="edit_product_id">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="edit_product_code">Product Code</label>
                    <input type="text" class="form-control" id="edit_product_code" name="edit_product_code" required readonly>
                  </div>
                  <div class="form-group">
                    <label for="edit_product_name">Product Name</label>
                    <input type="text" class="form-control" id="edit_product_name" name="edit_product_name" required>
                  </div>
                  <div class="form-group">
                    <label for="edit_description">Description</label>
                    <textarea class="form-control" id="edit_description" name="edit_description" required></textarea>
                  </div>
                  <div class="form-group">
                    <label for="edit_category_id">Category</label>
                    <select class="form-control" id="edit_category_id" name="edit_category_id" required>
                      <option value="">Select Category</option>
                      @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="edit_price">Price</label>
                    <input type="number" class="form-control" id="edit_price" name="edit_price" required min="0">
                  </div>
                  <div class="form-group">
                    <label for="edit_stock">Stock</label>
                    <input type="number" class="form-control" id="edit_stock" name="edit_stock" required min="0">
                  </div>
                  <div class="form-group">
                    <label for="edit_minimum_stock">Minimum Stock</label>
                    <input type="number" class="form-control" id="edit_minimum_stock" name="edit_minimum_stock" required min="0">
                  </div>
                </div>
              </div>
            </form>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary" onclick="updateProduk()">Update Produk</button>
          </div>
        </div>
      </div>
    </div>
    <script>
      let table;
      $(function() {
          table = $('#tabelku').DataTable({
              processing: true,
              serverSide: true,
              ajax: '{{ route('produk.data') }}',
              columns: [
                  { data: 'sku', name: 'sku' },
                  { data: 'name', name: 'name' },
                  { data: 'description', name: 'description' },
                  { data: 'category', name: 'category' },
                  { data: 'stock', name: 'stock' },
                  { data: 'action', name: 'action', orderable: false, searchable: false }
              ],
              order: [[0, 'asc']],
              language: {
                  processing: 'Loading...',
                  search: 'Search:',
                  lengthMenu: 'Show _MENU_ entries',
                  info: 'Showing _START_ to _END_ of _TOTAL_ entries',
                  infoEmpty: 'Showing 0 to 0 of 0 entries',
                  infoFiltered: '(filtered from _MAX_ total entries)',
              }
          });
      });
      function saveProduk() {
          let productCode = $('#product_code').val();
          let formData = {
              sku: productCode,
              name: $('#product_name').val(),
              description: $('#description').val(),
              category_id: $('#category_id').val(),
              price: $('#price').val(),
              stock: $('#stock').val(),
              minimum_stock: $('#minimum_stock').val(),
              _token: '{{ csrf_token() }}'
          };
          if (!formData.name || !formData.description || !formData.category_id || !formData.price || !formData.stock || !formData.minimum_stock) {
              $.notify({
                  title: 'Error',
                  message: 'Semua field harus diisi.',
                  type: 'danger'
              });
              return;
          }
          $('#formTambahProduk button[type="submit"]').prop('disabled', true);
          $('#formTambahProduk button[type="submit"]').text('Saving...');
          $.ajax({
              url: '{{ route('produk.store') }}',
              method: 'POST',
              data: formData,
              success: function(response) {
                  $('#modalTambah').modal('hide');
                  $('#formTambahProduk')[0].reset();
                  $('#formTambahProduk button[type="submit"]').prop('disabled', false);
                  table.ajax.reload();
                  $.notify({
                      title: 'Success',
                      message: 'Produk berhasil ditambahkan.',
                      type: 'success'
                  });
              },
              error: function(xhr) {
                  $('#formTambahProduk button[type="submit"]').prop('disabled', false);
                  $('#formTambahProduk button[type="submit"]').text('Save Produk');
                  $('#modalTambah').modal('hide');
                  $.notify({
                      title: 'Error',
                      message: 'Terjadi kesalahan saat menyimpan produk.',
                      type: 'danger'
                  });
              }
          });
      }
      document.getElementById("product_code")
      .addEventListener("keydown", function(e) {
          
        if (e.key === "Enter") {
          e.preventDefault();

          let barcode = this.value;

          fetch(`/produk/barcode`, {
              method: 'POST',
              headers: {
                  'Content-Type': 'application/json',
                  'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
              },
              body: JSON.stringify({ barcode: barcode })
          })
          .then(res => res.json())
          .then(data => {
            if (data.exists) {
                $.notify({
                    title: 'Error',
                    message: 'Barcode sudah terdaftar!',
                    type: 'danger'
                });

                $('#product_code').val('');
            }
          });
        }
      });

      let html5QrCode;
      function startScanner() {
          html5QrCode = new Html5Qrcode("reader");

          Html5Qrcode.getCameras().then(devices => {
              if (devices && devices.length) {

                  html5QrCode.start(
                      devices[0].id,
                      {
                          fps: 10,
                          qrbox: 250
                      },
                      (decodedText) => {

                          getProductByBarcode(decodedText);

                          html5QrCode.stop();
                      }
                  );

              }
          }).catch(err => {
              alert("Camera tidak tersedia");
          });
      }

      function editForm(url) {
        $.get(url)
        .done((response) => {
            $('#edit_product_id').val(response.id);
            $('#edit_product_code').val(response.sku);
            $('#edit_product_name').val(response.name);
            $('#edit_description').val(response.description);
            $('#edit_category_id').val(response.category_id);
            $('#edit_price').val(response.price);
            $('#edit_stock').val(response.stock);
            $('#edit_minimum_stock').val(response.minimum_stock);
            $('#modalEdit').modal('show');
        })
        .fail((errors) => {
            $.notify({
                title: 'Error',
                message: 'Tidak dapat menampilkan data!',
                type: 'danger'
            });
        });   
      }

      function updateProduk() {
          let id = $('#edit_product_id').val();
          let formData = {
              sku: $('#edit_product_code').val(),
              name: $('#edit_product_name').val(),
              description: $('#edit_description').val(),
              category_id: $('#edit_category_id').val(),
              price: $('#edit_price').val(),
              stock: $('#edit_stock').val(),
              minimum_stock: $('#edit_minimum_stock').val(),
              _token: '{{ csrf_token() }}',
              _method: 'PUT'
          };
          if ( !formData.name || !formData.description || !formData.category_id || !formData.price || !formData.stock || !formData.minimum_stock) {
              $.notify('All fields are required.', 'danger');
              return;
          }
          $('#formEditProduk button[type="submit"]').prop('disabled', true);
          $('#formEditProduk button[type="submit"]').text('Updating...');
          $.ajax({
              url: `/produk/${id}`,
              method: 'POST',
              data: formData,
              success: function(response) {
                  $('#modalEdit').modal('hide');
                  $('#formEditProduk')[0].reset();
                  $('#formEditProduk button[type="submit"]').prop('disabled', false);
                  table.ajax.reload();
                  $.notify('Produk berhasil diupdate.', 'success');
              },
              error: function(xhr) {
                  $('#formEditProduk button[type="submit"]').prop('disabled', false);
                  $('#formEditProduk button[type="submit"]').text('Update Produk');
                  $('#modalEdit').modal('hide');
                  $.notify('Terjadi kesalahan saat mengupdate produk.', 'danger');
              }
          });
      }

        function deleteData(url) {
          swal.fire({
              title: 'Are you sure?',
              text: 'This action cannot be undone.',
              icon: 'warning',
              showCancelButton: true,
              confirmButtonText: 'Yes, delete it!',
              cancelButtonText: 'No, cancel!',
              reverseButtons: true
          }).then((result) => {
            $.post(url, {
                _method: 'DELETE',
                _token: '{{ csrf_token() }}'
            })
            .done((response) => {
                table.ajax.reload();
                $.notify('Produk berhasil dihapus.', 'success');
            })
            .fail((errors) => {
                $.notify('Tidak dapat menghapus data!', 'danger');
            });
          });
        }
    </script>
@endsection