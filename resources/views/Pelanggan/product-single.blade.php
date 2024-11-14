<!DOCTYPE html>
<html lang="en">
  <head>
    <title>Minishop - Free Bootstrap 4 Template by Colorlib</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800" rel="stylesheet">

    <link rel="stylesheet" href="{{asset('Pelanggan/css/open-iconic-bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('Pelanggan/css/animate.css')}}">

    <link rel="stylesheet" href="{{asset('Pelanggan/css/owl.carousel.min.css')}}">
    <link rel="stylesheet" href="{{asset('Pelanggan/css/owl.theme.default.min.css')}}">
    <link rel="stylesheet" href="{{asset('Pelanggan/css/magnific-popup.css')}}">

    <link rel="stylesheet" href="{{asset('Pelanggan/css/aos.css')}}">

    <link rel="stylesheet" href="{{asset('Pelanggan/css/ionicons.min.css')}}">

    <link rel="stylesheet" href="{{asset('Pelanggan/css/bootstrap-datepicker.css')}}">
    <link rel="stylesheet" href="{{asset('Pelanggan/css/jquery.timepicker.css')}}">


    <link rel="stylesheet" href="{{asset('Pelanggan/css/flaticon.css')}}">
    <link rel="stylesheet" href="{{asset('Pelanggan/css/icomoon.css')}}">
    <link rel="stylesheet" href="{{asset('Pelanggan/css/style.css')}}">
  </head>
  <body class="goto-here">
		<div class="py-1 bg-black">
    	<div class="container">
    		<div class="row no-gutters d-flex align-items-start align-items-center px-md-0">
	    		<div class="col-lg-12 d-block">
		    		<div class="row d-flex">
		    			<div class="col-md pr-4 d-flex topper align-items-center">
					    	<div class="icon mr-2 d-flex justify-content-center align-items-center"><span class="icon-phone2"></span></div>
						    <span class="text">+ 1235 2355 98</span>
					    </div>
					    <div class="col-md pr-4 d-flex topper align-items-center">
					    	<div class="icon mr-2 d-flex justify-content-center align-items-center"><span class="icon-paper-plane"></span></div>
						    <span class="text">youremail@email.com</span>
					    </div>
					    <div class="col-md-5 pr-4 d-flex topper align-items-center text-lg-right">
						    <span class="text">3-5 Business days delivery &amp; Free Returns</span>
					    </div>
				    </div>
			    </div>
		    </div>
		  </div>
    </div>
    <section class="ftco-section">
    	<div class="container">
    		<div class="row">
                <div class="col-lg-6 mb-5 ftco-animate">
    				<a href="{{ asset('images/' . $product->image) }}" alt="{{ $product->nama_barang }}" class="image-popup prod-img-bg"><img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->nama_barang }}" class="img-fluid"></a>
    			</div>
    			<div class="col-lg-6 product-details pl-md-5 ftco-animate">
                <h3>{{$product->nama_barang }}</h3>
    				<div class="rating d-flex">
							<p class="text-left mr-4">
								<a href="#" class="mr-2">5.0</a>
								<a href="#"><span class="ion-ios-star-outline"></span></a>
								<a href="#"><span class="ion-ios-star-outline"></span></a>
								<a href="#"><span class="ion-ios-star-outline"></span></a>
								<a href="#"><span class="ion-ios-star-outline"></span></a>
								<a href="#"><span class="ion-ios-star-outline"></span></a>
							</p>
							<p class="text-left">
								<a href="#" class="mr-2" style="color: #000;">{{$product->stok}}<span style="color: #bbb;"> Stock</span></a>
							</p>
						</div>
    				<p class="price"><span>Rp{{number_format($product->harga_barang,0,',','.')}}</span></p>
    				<p>{{$product->deskripsi}}</p>
						<div class="row mt-4">
							<div class="col-md-6">
								<div class="form-group d-flex">
		            </div>
							</div>
                            <div class="w-100"></div>
                            <div class="input-group col-md-6 d-flex mb-3">
                                <span class="input-group-btn mr-2">
                                    <button type="button" class="quantity-left-minus btn" data-type="minus" data-field="">
                                        <i class="ion-ios-remove"></i>
                                    </button>
                                </span>
                                <input type="text" id="quantity" name="quantity" class="quantity form-control input-number" value="1" min="1" max="100" data-harga="{{ $product->harga_barang }}">
                                <span class="input-group-btn ml-2">
                                    <button type="button" class="quantity-right-plus btn" data-type="plus" data-field="">
                                        <i class="ion-ios-add"></i>
                                    </button>
                                </span>
                            </div>
                            <div class="w-100"></div>
                            <div class="col-md-12">
                                <p style="color: #000;"><span id="total-harga">Rp.{{ number_format($product->harga_barang ,0,',','.') }}</span></p>
                            </div>
          	<p><a href="/cart" class="btn btn-black py-3 px-5 mr-2">Simpan Keranjang</a><a href="/checkout" class="btn btn-primary py-3 px-5">Beli</a></p>
    			</div>
    		</div>
          </div>
        </div>
    	</div>
    <footer class="ftco-footer ftco-section">
      <div class="container">
      	<div class="row">
      		<div class="mouse">
						<a href="#" class="mouse-icon">
							<div class="mouse-wheel"><span class="ion-ios-arrow-up"></span></div>
						</a>
					</div>
      	</div>
        <div class="row mb-5">
          <div class="col-md">
            <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2">Minishop</h2>
              <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia.</p>
              <ul class="ftco-footer-social list-unstyled float-md-left float-lft mt-5">
                <li class="ftco-animate"><a href="#"><span class="icon-twitter"></span></a></li>
                <li class="ftco-animate"><a href="#"><span class="icon-facebook"></span></a></li>
                <li class="ftco-animate"><a href="#"><span class="icon-instagram"></span></a></li>
              </ul>
            </div>
          </div>
          <div class="col-md">
            <div class="ftco-footer-widget mb-4 ml-md-5">
              <h2 class="ftco-heading-2">Menu</h2>
              <ul class="list-unstyled">
                <li><a href="#" class="py-2 d-block">Shop</a></li>
                <li><a href="#" class="py-2 d-block">About</a></li>
                <li><a href="#" class="py-2 d-block">Journal</a></li>
                <li><a href="#" class="py-2 d-block">Contact Us</a></li>
              </ul>
            </div>
          </div>
          <div class="col-md-4">
             <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2">Help</h2>
              <div class="d-flex">
	              <ul class="list-unstyled mr-l-5 pr-l-3 mr-4">
	                <li><a href="#" class="py-2 d-block">Shipping Information</a></li>
	                <li><a href="#" class="py-2 d-block">Returns &amp; Exchange</a></li>
	                <li><a href="#" class="py-2 d-block">Terms &amp; Conditions</a></li>
	                <li><a href="#" class="py-2 d-block">Privacy Policy</a></li>
	              </ul>
	              <ul class="list-unstyled">
	                <li><a href="#" class="py-2 d-block">FAQs</a></li>
	                <li><a href="#" class="py-2 d-block">Contact</a></li>
	              </ul>
	            </div>
            </div>
          </div>
          <div class="col-md">
            <div class="ftco-footer-widget mb-4">
            	<h2 class="ftco-heading-2">Have a Questions?</h2>
            	<div class="block-23 mb-3">
	              <ul>
	                <li><span class="icon icon-map-marker"></span><span class="text">203 Fake St. Mountain View, San Francisco, California, USA</span></li>
	                <li><a href="#"><span class="icon icon-phone"></span><span class="text">+2 392 3929 210</span></a></li>
	                <li><a href="#"><span class="icon icon-envelope"></span><span class="text">info@yourdomain.com</span></a></li>
	              </ul>
	            </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12 text-center">
          </div>
        </div>
      </div>
    </footer>



  <!-- loader -->
  <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/></svg></div>


  <script src="{{asset('Pelanggan/js/jquery.min.js')}}"></script>
  <script src="{{asset('Pelanggan/js/jquery-migrate-3.0.1.min.js')}}"></script>
  <script src="{{asset('Pelanggan/js/popper.min.js')}}"></script>
  <script src="{{asset('Pelanggan/js/bootstrap.min.js')}}"></script>
  <script src="{{asset('Pelanggan/js/jquery.easing.1.3.js')}}"></script>
  <script src="{{asset('Pelanggan/js/jquery.waypoints.min.js')}}"></script>
  <script src="{{asset('Pelanggan/js/jquery.stellar.min.js')}}"></script>
  <script src="{{asset('Pelanggan/js/owl.carousel.min.js')}}"></script>
  <script src="{{asset('Pelanggan/js/jquery.magnific-popup.min.js')}}"></script>
  <script src="{{asset('Pelanggan/js/aos.js')}}"></script>
  <script src="{{asset('Pelanggan/js/jquery.animateNumber.min.js')}}"></script>
  <script src="{{asset('Pelanggan/js/bootstrap-datepicker.js')}}"></script>
  <script src="{{asset('Pelanggan/js/scrollax.min.js')}}"></script>
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
  <script src="{{asset('Pelanggan/js/google-map.js')}}"></script>
  <script src="{{asset('Pelanggan/js/main.js')}}"></script>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function() {
      const hargaBarang = parseInt($('#quantity').data('harga'));

      // Fungsi untuk memperbarui total harga
      function updateTotal() {
          let quantity = parseInt($('#quantity').val());

          // Batasi quantity maksimum 100 dan minimum 1
          if (quantity > 100) {
              quantity = 100;
              $('#quantity').val(quantity);
          } else if (quantity < 1 || isNaN(quantity)) {
              quantity = 1;
              $('#quantity').val(quantity);
          }

          const totalHarga = quantity * hargaBarang;
          $('#total-harga').text('Rp.' + new Intl.NumberFormat('id-ID').format(totalHarga));
      }

      // Event saat input quantity diubah langsung dengan mengetik
      $('#quantity').on('input', function() {
          updateTotal();
      });

      // Event untuk tombol tambah
      $('.quantity-right-plus').on('click', function(e) {
          e.preventDefault();
          let quantity = parseInt($('#quantity').val());
          if (quantity < 100) {
              $('#quantity').val(quantity + 1);
              updateTotal();
          }
      });

      // Event untuk tombol kurang
      $('.quantity-left-minus').on('click', function(e) {
          e.preventDefault();
          let quantity = parseInt($('#quantity').val());
          if (quantity > 1) {
              $('#quantity').val(quantity - 1);
              updateTotal();
          }
      });
  });
  </script>


  </body>
</html>
