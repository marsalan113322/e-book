@include('user.navbar')

 <section class="hero-wrap hero-wrap-2" style="background-image: url('user/images/bg_5.jpg');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
          <div class="col-md-9 ftco-animate mb-0 text-center">
          	<p class="breadcrumbs mb-0"><span class="mr-2"><a href="/dashboard">Home <i class="fa fa-chevron-right"></i></a></span> <span>Top Seller <i class="fa fa-chevron-right"></i></span></p>
            <h1 class="mb-0 bread">Top Seller</h1>
          </div>
        </div>
      </div>
    </section>
			<section class="ftco-section">
			<div class="container">
				<div class="row justify-content-center mb-4">
          <div class="col-md-10">
          	<div class="row mb-4">
							<!-- <div class="col-md-12 d-flex justify-content-between align-items-center">
								<h4 class="product-select">Select Types of Products</h4>
								<select class="selectpicker" multiple>
				          <option>Audio Books</option>
				          <option>Business Books</option>
				          <option>Children Books</option>
				          <option>Cooking</option>
				          <option>Lifestyles</option>
				          <option>Mystery</option>
				          <option>Romance</option>
				          <option>Science Fiction</option>
				          <option>History</option>
				        </select>
							</div> -->
						</div>
          </div>
        </div>
			</div>
    	<div class="container-fluid px-md-5">
    		<div class="row">
				
                 @foreach($books as $b)
    			<div class="col-md-6 col-lg-4 d-flex">
    				<div class="book-wrap d-lg-flex">
    					<div class="img d-flex justify-content-end" style="background-image: url(user/images/book-1.jpg);">
    						<div class="in-text">
    							<a href="#" class="icon d-flex align-items-center justify-content-center" data-toggle="tooltip" data-placement="left" title="Add to cart">
    								<span class="flaticon-shopping-cart"></span>
    							</a>
    							<a href="#" class="icon d-flex align-items-center justify-content-center" data-toggle="tooltip" data-placement="left" title="Add to Wishlist">
    								<span class="flaticon-heart-1"></span>
    							</a>
    							<a href="#" class="icon d-flex align-items-center justify-content-center" data-toggle="tooltip" data-placement="left" title="Quick View">
    								<span class="flaticon-search"></span>
    							</a>
    							<a href="#" class="icon d-flex align-items-center justify-content-center" data-toggle="tooltip" data-placement="left" title="Compare">
    								<span class="flaticon-visibility"></span>
    							</a>
    						</div>
    					</div>
   				<div class="text p-4">
    						<p class="mb-2"><span class="price">{{$b->book_price}}</span></p>
    						<h2><a href="#">{{$b->book_name}}</a></h2>
    						<span class="position">{{$b->book_desc}}</span>

                               @if(Auth::id())

                               @if ($b->book_price == 'free')
                            <a target="_blank" href="{{url('book_pdf' , $b->book_pdf )}}" class="btn btn-secondary text-light">Read / Download</a>


                           @else
                             <a href="{{ url('/order' , $b->id) }}" class="btn btn-secondary">Buy Now</a>
                           @endif


                            @else
                             <a href="/login" class="btn btn-secondary">Continue to Login</a>

                            @endif





    					</div>
    				</div>
    			</div>


				@endforeach


    			
    		</div>
    	</div>
    </section>
		 <!-- .section -->



@include('user.footer')