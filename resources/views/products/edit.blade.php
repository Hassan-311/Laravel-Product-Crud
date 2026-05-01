<!doctype html>
<html lang="en">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- Bootstrap CSS v5.2.1 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>

    <body>

        <div class="bg-dark text-center text-white py-1">
            <h1 class="h3">Laravel CRUD</h1>
        </div>
        <div class="container">
            <div class="row">
                <div class="d-flex justify-content-end p-0 mt-3">
                    <a href="{{ route('products.index') }}" class="btn btn-dark me-3">Back</a>

                    <a href="{{ route('products.store') }}" class="btn btn-dark">View All Products</a>
                </div>
                <div class="card p-0 mt-3">
                    <div class="card-header bg-dark text-white">
                        <h4>Edit Products</h4>
                    </div>
                    <div class="card-body shadow-lg">
                        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <input type="hidden" id="product_id" value="{{ $product->id }}">

                            <div class="mb-3">
                                <label>Name</label>
                                <input type="text" name="name" id="name" value="{{ $product->name }}" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label>SKU</label>
                                <input type="text" name="sku" id="sku" value="{{ $product->sku }}" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label>Price</label>
                                <input type="text" name="price" id="price" value="{{ $product->price }}" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label>Image</label>
                                <input type="file" name="image" id="image" class="form-control">
                            </div>

                            <button type="button" class="btn btn-success" id="update-product">Update</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script>
            $(document).ready(function(){

                $("#update-product").click(function(e){
                    e.preventDefault();

                    let id = $("#product_id").val();
                    
                    let formdata = new FormData();
                    formdata.append('name', $("#name").val());
                    formdata.append('sku', $("#sku").val());
                    formdata.append('price', $("#price").val());
                    
                    if($("#image")[0].files.length > 0){
                        formdata.append('image', $("#image")[0].files[0]);
                    }

                    formdata.append('_token', $("meta[name='csrf-token']").attr("content"));
                    formdata.append('_method','PUT');

                    $.ajax({
                        url: `/products/${id}`,
                        type: "POST",
                        data: formdata,
                        processData: false,
                        contentType: false,
                        dataType: "json",

                        success: function(response){
                            if(response.status){
                                swal.fire({
                                    icon: "success",
                                    title: "success",
                                    text: "Product Updated Successfully",
                                    showConfirmButton: false,
                                    timer: 3000
                                });

                                setTimeout(function(){
                                    window.location.href = "/products";
                                },4000);
                            }
                        },
                        error: function(error){
                            console.log(error);
                        }
                    });
                });
            });
        </script>
       
        <!-- Bootstrap JavaScript Libraries -->
        <script
            src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
            crossorigin="anonymous"
        ></script>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
            integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
            crossorigin="anonymous"
        ></script>
    </body>
</html>

