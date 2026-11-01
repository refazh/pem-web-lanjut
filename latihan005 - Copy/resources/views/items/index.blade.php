<!DOCTYPE html>
<html lang="en">
<head>
    <title>CRUD Items</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.8/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/3.1.3/css/dataTables.bootstrap5.min.css">
</head>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.8/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/3.1.3/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/3.1.3/js/dataTables.bootstrap5.min.js"></script>
<body>

<div class="container mt-3">
  <h2>Data Item</h2>         
  <button type="button" class="btn btn-success" 
  data-bs-toggle="modal" data-bs-target="#modaltambah" id="tambah">ADD</button> 
  <table class="table table-striped" id="tableitem">
    <thead>
      <tr>
      <th>Action</th> <th>Id</th> <th>Name</th> <th>Description</th> <th>Price</th><th>Stock</th>
      </tr>
    </thead>
    <tbody>
      @foreach($item as $x)
      <tr>
        <td><button type="button" class="btn btn-success">Edit</button></td>
        <td>{{$x->id}}</td>
        <td>{{$x->name}}</td>
        <td>{{$x->description}}</td>
        <td>{{$x->price}}</td>
        <td>{{$x->stock}}</td>
      </tr>   
      @endforeach
    </tbody>
  </table>
</div>
<!-- The Modal -->
<div class="modal" id="modaltambah">
  <div class="modal-dialog">
    <div class="modal-content">
      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Tambah Item</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <!-- Modal body -->
    <div class="modal-body">
    <div class="mt-3">
    <input type="text" class="form-control" id="name" 
    placeholder="Enter Name" name="name">
    </div>
    <div class="mt-3">
    <input type="text" class="form-control" id="description" 
    placeholder="Enter Description" name="description">
    </div>
    <div class="mt-3">
    <input type="number" class="form-control" id="price" 
    placeholder="Enter Price" name="price">
    </div>
    <div class="mt-3">
    <input type="number" class="form-control" id="stock" 
    placeholder="Enter Stock" name="stock">
    </div>

      </div>

      <!-- Modal footer -->
      <div class="modal-footer">
      <button type="button" class="btn btn-success" data-bs-dismiss="modal" id="save1">Save</button>
      <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>  


<script>
new DataTable('#tableitem');
$('#save1').on("click", function() {
        var formData = new FormData();
        console.log("tes");
        // Membuat objek FormData dari elemen form
        let name = $("#name").val();
        let description = $("#description").val();
        let price = $("#price").val();
        let stock = $("#stock").val();
            

        // Tambah data ekstra jika diperlukan (opsional)
        formData.append('name', name);
        formData.append('description', description);
        formData.append('price', price);
        formData.append('stock', stock);
        // Tambahkan CSRF Token ke dalam FormData 
         var csrfToken = $('meta[name="csrf-token"]').attr('content');
        formData.append('_token', csrfToken); 

        $.ajax({
            type: 'POST',
            url: 'items', // URL tujuan backend Anda
            data: formData,
            processData: false,  // Wajib: cegah jQuery memproses data menjadi string
            contentType: false,  // Wajib: biarkan browser menentukan header multipart/form-data
            success: function (response) {
                console.log('Sukses:', response);
                alert('Data berhasil dikirim!');
            },
            error: function (xhr, status, error) {
                console.error('Gagal:', error);
            }
        });
        
    });


</script>
</body>
</html>
