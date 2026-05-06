	<!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4"  >
				<!-- Brand Logo -->
				<a href="#" class="brand-link text-center">
					<span class="brand-text font-weight-light"> 
					<img src="{{asset('front-assets/images/tnt-logo.png')}}" class='img-fluid' alt="" style="width:50px;" >
					</span>
				</a>
				<!-- Sidebar -->
				<div class="sidebar" data-aos="fade-left">
					<!-- Sidebar user (optional) -->
					<nav class="mt-2">
						<ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
							<!-- Add icons to the links using the .nav-icon class
								with font-awesome or any other icon font library -->
							<li class="nav-item">
								<a href="{{route('admin.dashboard')}}" class="nav-link active-dash">
								<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256zm320 96c0-26.9-16.5-49.9-40-59.3V88c0-13.3-10.7-24-24-24s-24 10.7-24 24V292.7c-23.5 9.5-40 32.5-40 59.3c0 35.3 28.7 64 64 64s64-28.7 64-64zM144 176a32 32 0 1 0 0-64 32 32 0 1 0 0 64zm-16 80a32 32 0 1 0 -64 0 32 32 0 1 0 64 0zm288 32a32 32 0 1 0 0-64 32 32 0 1 0 0 64zM400 144a32 32 0 1 0 -64 0 32 32 0 1 0 64 0z"/></svg>									<p>Dashboard</p> 
								</a>																
							</li>
							<li class="nav-item">
								<a href="{{route('categories.index')}}" class="nav-link">
								<svg class="ionicon side-menu__icon" viewBox="0 0 512 512">
											<title>Category</title>
											<rect x="64" y="64" width="80" height="80" rx="40" ry="40" fill="none" stroke="currentColor" stroke-miterlimit="10" stroke-width="32"></rect>
											<rect x="216" y="64" width="80" height="80" rx="40" ry="40" fill="none" stroke="currentColor" stroke-miterlimit="10" stroke-width="32"></rect>
											<rect x="368" y="64" width="80" height="80" rx="40" ry="40" fill="none" stroke="currentColor" stroke-miterlimit="10" stroke-width="32"></rect>
											<rect x="64" y="216" width="80" height="80" rx="40" ry="40" fill="none" stroke="currentColor" stroke-miterlimit="10" stroke-width="32"></rect>
											<rect x="216" y="216" width="80" height="80" rx="40" ry="40" fill="none" stroke="currentColor" stroke-miterlimit="10" stroke-width="32"></rect>
											<rect x="368" y="216" width="80" height="80" rx="40" ry="40" fill="none" stroke="currentColor" stroke-miterlimit="10" stroke-width="32"></rect>
											<rect x="64" y="368" width="80" height="80" rx="40" ry="40" fill="none" stroke="currentColor" stroke-miterlimit="10" stroke-width="32"></rect>
											<rect x="216" y="368" width="80" height="80" rx="40" ry="40" fill="none" stroke="currentColor" stroke-miterlimit="10" stroke-width="32"></rect>
											<rect x="368" y="368" width="80" height="80" rx="40" ry="40" fill="none" stroke="currentColor" stroke-miterlimit="10" stroke-width="32"></rect>
										</svg>									<p>Category</p>
								</a>
							</li>
							<li class="nav-item">
								<a href="{{route('sub-categories.index')}}" class="nav-link">
								<svg class="ionicon side-menu__icon" viewBox="0 0 512 512">
									<title>Sub Category</title>
									<path d="M448 341.37V170.61A32 32 0 00432.11 143l-152-88.46a47.94 47.94 0 00-48.24 0L79.89 143A32 32 0 0064 170.61v170.76A32 32 0 0079.89 369l152 88.46a48 48 0 0048.24 0l152-88.46A32 32 0 00448 341.37z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="32"></path>
									<path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="32" d="M69 153.99l187 110 187-110M256 463.99v-200"></path>
								</svg>
								<p>Sub Category</p>
								</a>
							</li>
							<li class="nav-item">
								<a href="{{route('stones.index')}}" class="nav-link">
								<svg class="ionicon side-menu__icon" viewBox="0 0 512 512">
											<title>Cones Size</title>
											<circle cx="256" cy="256" r="192" fill="none" stroke="currentColor" stroke-linecap="round" stroke-miterlimit="10" stroke-width="32"></circle>
											<circle cx="256" cy="256" r="64" fill="none" stroke="currentColor" stroke-miterlimit="10" stroke-width="32"></circle>
											<path fill="none" stroke="currentColor" stroke-linecap="round" stroke-miterlimit="10" stroke-width="32" d="M224 192L171 85M288 192l53-107M327.55 255.81l119.41.13M299.09 313.13l72.25 95.06M184.45 255.81l-119.41.13M212.91 313.13l-72.25 95.06"></path>
										</svg>								<p>Property Location</p>
								</a>
							</li>
							<li class="nav-item">
								<a href="{{route('brands.index')}}" class="nav-link">
								<svg class="ionicon side-menu__icon" viewBox="0 0 512 512">
											<title>Developers</title>
											<path fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="32" d="M336 320H32L184 48l152 272zM265.32 194.51A144 144 0 11192 320"></path>
										</svg>									<p>Developers</p>
								</a>
							</li>
							
							<li class="nav-item">
								<a href="{{route('products.index')}}" class="nav-link">
								<svg class="ionicon side-menu__icon" viewBox="0 0 512 512">
											<title>Properties</title>
											<rect x="64" y="176" width="384" height="256" rx="28.87" ry="28.87" fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="32"></rect>
											<path stroke="currentColor" stroke-linecap="round" stroke-miterlimit="10" stroke-width="32" d="M144 80h224M112 128h288"></path>
										</svg>									<p>Properties</p>
								</a>
							</li>
							<li class="nav-item d-none">
								<a href="{{route('coupons.index')}}" class="nav-link">
								<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512"><!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M374.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-320 320c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l320-320zM128 128A64 64 0 1 0 0 128a64 64 0 1 0 128 0zM384 384a64 64 0 1 0 -128 0 64 64 0 1 0 128 0z"/></svg>									<p>Discount</p>
								</a>
							</li>
							<li class="nav-item d-none">
								<a href="{{route('shipping.create')}}" class="nav-link">
									<!-- <i class="nav-icon fas fa-tag"></i> -->
									<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512"><!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M48 0C21.5 0 0 21.5 0 48V368c0 26.5 21.5 48 48 48H64c0 53 43 96 96 96s96-43 96-96H384c0 53 43 96 96 96s96-43 96-96h32c17.7 0 32-14.3 32-32s-14.3-32-32-32V288 256 237.3c0-17-6.7-33.3-18.7-45.3L512 114.7c-12-12-28.3-18.7-45.3-18.7H416V48c0-26.5-21.5-48-48-48H48zM416 160h50.7L544 237.3V256H416V160zM112 416a48 48 0 1 1 96 0 48 48 0 1 1 -96 0zm368-48a48 48 0 1 1 0 96 48 48 0 1 1 0-96z"/></svg>									<p>Shipping</p>
								</a>
							</li>							
							<li class="nav-item d-none">
								<a href="{{route('orders.index')}}" class="nav-link">
								<svg xmlns="http://www.w3.org/2000/svg" class="svg-secondary total-order-svg main-dashboard-cards-svg" enable-background="new 0 0 24 24" height="24px" viewBox="0 0 24 24" width="24px" fill="#175787">
														<g>
															<rect fill="none" height="24" width="24"></rect>
															<path d="M18,6h-2c0-2.21-1.79-4-4-4S8,3.79,8,6H6C4.9,6,4,6.9,4,8v12c0,1.1,0.9,2,2,2h12c1.1,0,2-0.9,2-2V8C20,6.9,19.1,6,18,6z M12,4c1.1,0,2,0.9,2,2h-4C10,4.9,10.9,4,12,4z M18,20H6V8h2v2c0,0.55,0.45,1,1,1s1-0.45,1-1V8h4v2c0,0.55,0.45,1,1,1s1-0.45,1-1V8 h2V20z"></path>
														</g>
													</svg>									<p>Orders</p>
								</a>
							</li>
							
							<li class="nav-item">
								<a href="{{route('blogs.index')}}" class="nav-link">
								<svg xmlns="http://www.w3.org/2000/svg" height="24px" class="svg-warning total-sales-svg main-dashboard-cards-svg" viewBox="0 0 24 24" width="24px" fill="#175787">
														<path d="M0 0h24v24H0V0z" fill="none"></path>
														<path d="M16 6l2.29 2.29-4.88 4.88-4-4L2 16.59 3.41 18l6-6 4 4 6.3-6.29L22 12V6h-6z"></path>
													</svg>									<p>Blogs</p>
								</a>
							</li>
							<li class="nav-item">
								<a href="{{route('contacts.index')}}" class="nav-link">
								<svg class="ionicon side-menu__icon" viewBox="0 0 512 512">
											<title>Contact Response</title>
											<path d="M448 64L64 240.14h200a8 8 0 018 8V448z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="32"></path>
										</svg>								<p>Contact Response</p>
								</a>
							</li>
							<li class="nav-item">
								<a href="{{route('newsletters.index')}}" class="nav-link">
								<svg class="ionicon side-menu__icon" viewBox="0 0 512 512">
											<title>Newsletters Response</title>
											<path d="M448 64L64 240.14h200a8 8 0 018 8V448z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="32"></path>
										</svg>	
																			<p>Newsletters Response</p>
								</a>
							</li>
							<li class="nav-item d-none">
								<a href="users.html" class="nav-link">
								<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512"><!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M144 0a80 80 0 1 1 0 160A80 80 0 1 1 144 0zM512 0a80 80 0 1 1 0 160A80 80 0 1 1 512 0zM0 298.7C0 239.8 47.8 192 106.7 192h42.7c15.9 0 31 3.5 44.6 9.7c-1.3 7.2-1.9 14.7-1.9 22.3c0 38.2 16.8 72.5 43.3 96c-.2 0-.4 0-.7 0H21.3C9.6 320 0 310.4 0 298.7zM405.3 320c-.2 0-.4 0-.7 0c26.6-23.5 43.3-57.8 43.3-96c0-7.6-.7-15-1.9-22.3c13.6-6.3 28.7-9.7 44.6-9.7h42.7C592.2 192 640 239.8 640 298.7c0 11.8-9.6 21.3-21.3 21.3H405.3zM224 224a96 96 0 1 1 192 0 96 96 0 1 1 -192 0zM128 485.3C128 411.7 187.7 352 261.3 352H378.7C452.3 352 512 411.7 512 485.3c0 14.7-11.9 26.7-26.7 26.7H154.7c-14.7 0-26.7-11.9-26.7-26.7z"/></svg>									<p>Users</p>
								</a>
							</li>
							<li class="nav-item d-none">
								<a href="pages.html" class="nav-link">
								<svg class="ionicon side-menu__icon" viewBox="0 0 512 512">
											<title>Pages</title>
											<rect x="128" y="128" width="336" height="336" rx="57" ry="57" fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="32"></rect>
											<path d="M383.5 128l.5-24a56.16 56.16 0 00-56-56H112a64.19 64.19 0 00-64 64v216a56.16 56.16 0 0056 56h24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="32"></path>
										</svg>									<p>Pages</p>
								</a>
							</li>							
						</ul>
					</nav>
					<!-- /.sidebar-menu -->
				</div>
				<!-- /.sidebar -->
         	</aside>