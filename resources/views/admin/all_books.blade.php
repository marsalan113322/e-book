@include('admin.navbar')

<div class="container-fluid pt-4 px-4">
                <div class="row g-4">


    <div class="col-12">
                        <div class="bg-secondary rounded h-100 p-4">
                            <h6 class="mb-4">All Orders>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">Id</th>
                                            <th scope="col">Book Name</th>
                                            <th scope="col">Book Description</th>
                                            <th scope="col">Book Price</th>
                                            <th scope="col">Cover image</th>
                                            <th scope="col">Book pdf</th>
                                            <th scope="col">Action</th>
                                        </tr>       
                                    </thead>            
                                    <tbody>
                                     @foreach ($books as $b)
                                     <tr>
                                        <td>{{$b->id}}</td>
                                        <td>{{$b->book_name}}</td>
                                        <td>{{$b->book_desc}}</td>
                                        <td>{{$b->book_price}}</td>
                                        <td><img style="height: 60px;width:80px;" src="{{url('book_cover_image',$b->cover_image)}}" alt=""></td>
                                        <td><a href="{{url('book_pdf',$b->book_pdf)}}" class="btn btn-success">Read/Download</a></td>
                                        <td>
                                         
                                               <a href="{{url('/delete_book',$b->id)}}" class="text-light"><button class="btn btn-danger">Delete Book</button></a>
                                        </td>
                                        

                                          </tr>


                                      @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>




                </div>
</div>

@include('admin.footer')