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

        <div class="container">
            <div class="row">
                <div class="d-flex justify-content-end p-0 mt-3">
                    <a href="{{ route('products.create') }}" class="btn btn-dark">Create</a>
                </div>
                <div class="card p-0 mt-3">
                    <div class="card-header bg-dark text-white">
                        <h4 class="h4">Products</h4>
                    </div>
                    <div class="card-body shadow lg">
                           <h2>All Products</h2>

                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>SKU</th>
                                    <th>Price</th>
                                    <th>Image</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="product-table-body">
                                
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <script>
            $(document).ready(function(){
                $.ajax({
                    type: "GET",
                    url: "/products",
                    dataType: "json",
                    success: function(response){
                        console.log(response);

                        if(!response.products){
                            console.log("Products nhi aarhi");
                            return;
                        }

                        
                        let tbody = $("#product-table-body");
                        tbody.html("");
                        $.each(response.products, function(key, product){
                            tbody.append(`
                                <tr>
                                    <td>${product.id}</td>
                                    <td>${product.name}</td>
                                    <td>${product.sku}</td>
                                    <td>${product.price}</td>
                                    <td>${product.image ? '<img src="/uploads/products/'+product.image+'"width="50">': ''}</td>
                                    <td><button class="btn btn-warning btn-sm edit-product" data-id="${product.id}">Edit</button>
                                       <button class="btn btn-danger btn-sm delete-product" data-id="${product.id}">Delete</button> 
                                    </td>
                                </tr>
                            `);
                        });
                    },
                    error:function(error){
                        console.log(error);
                    } 
                });
            });

            $(document).on('click','.edit-product', function(){
                let id = $(this).data('id');

                window.location.href = `/products/${id}/edit`;
            });

            $(document).on('click','.delete-product', function(){
                let id = $(this).data('id');
                let button = $(this);

                swal.fire({
                    title: "Are You Sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: "#d33",
                    confirmButtonColor: "#3085d6",
                    confirmButtonText: "yes, delete it!"

                }).then((result) =>{
                    if(result.isConfirmed){

                        $.ajax({
                            url: `/products/${id}`,
                            type: "POST",
                            data: {
                                _token: $("meta[name='csrf-token']").attr("content"),
                                _method: "DELETE"
                            },
                            success: function(response){

                                console.log(response)
                                if(response.status){
                                    button.closest("tr").remove();
                                      swal.fire(
                                         "Deleted!",
                                         "Product has been deleted.",
                                         "success"
                                      );
                                }
                            },
                            error: function(error){
                                console.log("Error:", error);
                            }
                        });
                    }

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

