@include('admin.navbar')


@if(session('success'))
    <div id="success-alert" class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

    <script>
        // 3 second (3000ms) baad alert fade-out aur hide ho jayega
        setTimeout(function() {
            let alert = document.getElementById('success-alert');
            if (alert) {
                alert.classList.remove('show');
                alert.classList.add('fade');
                setTimeout(() => alert.remove(), 500); // poori tarah remove ho jaye
            }
        }, 3000);
    </script>
@endif












<!-- Form Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="row g-4">
                    <div class="col-sm-12 col-xl-6">
                        <div class="bg-secondary rounded h-100 p-4">
                            <h6 class="mb-4">Add Books</h6>
                            <form method="POST" action="/add_books_data" enctype="multipart/form-data">
                            @csrf    
                            <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Book Name</label>
                                    <input type="text" name="book_name" class="form-control" id="exampleInputEmail" 
                                        aria-describedby="emailHelp">
                                   
                                </div>
                                <div class="mb-3">
                                    <label  for="exampleInputEmail1" class="form-label">Book Description</label>
                                    <input type="text" name="book_desc" class="form-control" id="exampleInputEmail1"
                                        aria-describedby="emailHelp">
                                   
                                </div>
                                 <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Book Price</label>
                                    <input type="text" name="book_price" class="form-control" id="exampleInputEmail1"
                                        aria-describedby="emailHelp">
                                   
                                </div>
                                 <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Cover Image</label>
                                    <input type="file" name="cover_image" class="form-control" id="exampleInputEmail1"
                                        >
                                 </div>
                                 <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Book Pdf</label>
                                    <input type="file" name="book_pdf" class="form-control" id="exampleInputEmail1"
                                        >
                                 </div>
                                <button type="submit" class="btn btn-primary">Add Book</button>
                            </form>
                        </div>
                    </div>
                   
                </div>
            </div>



            <!-- Form End -->

        






@include('admin.footer')