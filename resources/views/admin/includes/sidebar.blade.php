<!-- sidebar -->
        <div class="sidebar px-4 py-4 py-md-4 me-0">
            <div class="d-flex flex-column h-100">
                <a href="{{ route('dashboard') }}" class="mb-0 brand-icon">
                    <span class="logo-icon">
                        <i class="bi bi-bag-check-fill fs-4"></i>
                    </span>
                    <span class="logo-text">Terrapreta</span>
                </a>
                <!-- Menu: main ul -->
                <ul class="menu-list flex-grow-1 mt-3">
                    <li><a class="m-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="icofont-home fs-5"></i> <span>Dashboard</span></a></li>

                    <li class="collapsed">
                        <a class="m-link {{ request()->routeIs('category') ? 'active' : '' }} {{ request()->routeIs('category.addCategory') ? 'active' : '' }} {{ request()->routeIs('category.edit') ? 'active' : '' }}" data-bs-toggle="collapse" data-bs-target="#menu-category" href="javascript:void(0);">
                            <i class="icofont-truck-loaded fs-5"></i> <span>Category</span> <span class="arrow icofont-rounded-down ms-auto text-end fs-5"></span></a>
                            <!-- Menu: Sub menu ul -->
                            <ul class="sub-menu collapse" id="menu-category">
                                <li><a class="ms-link {{ request()->routeIs('category') ? 'active' : '' }}" href="{{ route('category') }}">List</a></li>
                                <li><a class="ms-link {{ request()->routeIs('category.addCategory') ? 'active' : '' }}" href="{{ route('category.addCategory') }}"> Add</a></li>
                            </ul> 
                    </li> 
                    <li><a class="m-link {{ request()->routeIs('keyword') ? 'active' : '' }}" href="{{ route('keyword') }}"><i class="icofont-truck-loaded fs-5"></i> <span>Keyword</span></a></li>
                    <li><a class="m-link {{ request()->routeIs('keyBenifits') ? 'active' : '' }}" href="{{ route('keyBenifits') }}"><i class="icofont-truck-loaded fs-5"></i> <span>Key Benifits</span></a></li>

                    <li class="collapsed">
                        <a class="m-link {{ request()->routeIs('product') ? 'active' : '' }} {{ request()->routeIs('product.addProduct') ? 'active' : '' }}" data-bs-toggle="collapse" data-bs-target="#menu-product" href="javascript:void(0);">
                            <i class="icofont-truck-loaded fs-5"></i> <span>Products</span> <span class="arrow icofont-rounded-down ms-auto text-end fs-5"></span></a>
                            <!-- Menu: Sub menu ul -->
                            <ul class="sub-menu collapse" id="menu-product">
                                <li><a class="ms-link {{ request()->routeIs('product') ? 'active' : '' }}" href="{{ route('product') }}">Product List</a></li>
                                <li><a class="ms-link {{ request()->routeIs('product.addProduct') ? 'active' : '' }}" href="{{ route('product.addProduct') }}">Product Add</a></li>
                            </ul> 
                    </li>
                    
                    <li><a class="m-link {{ request()->routeIs('jobs','jobs.addJobs','jobs.edit') ? 'active' : '' }}" href="{{ route('jobs') }}"><i class="icofont-truck-loaded fs-5"></i> <span>Jobs</span></a></li>
                    <li class="collapsed">
                        <a class="m-link {{ request()->routeIs('milestone') ? 'active' : '' }} {{ request()->routeIs('milestone.addmilestone') ? 'active' : '' }} {{ request()->routeIs('milestone.edit') ? 'active' : '' }}" data-bs-toggle="collapse" data-bs-target="#menu-milestone" href="javascript:void(0);">
                            <i class="icofont-truck-loaded fs-5"></i> <span>Milestone</span> <span class="arrow icofont-rounded-down ms-auto text-end fs-5"></span></a>
                            <!-- Menu: Sub menu ul -->
                            <ul class="sub-menu collapse" id="menu-milestone">
                                <li><a class="ms-link {{ request()->routeIs('milestone') ? 'active' : '' }}" href="{{ route('milestone') }}">List</a></li>
                                <li><a class="ms-link {{ request()->routeIs('milestone.addmilestone') ? 'active' : '' }}" href="{{ route('milestone.addmilestone') }}">Add</a></li>
                            </ul>
                    </li>
                    
                    <li class="collapsed">
                        <a class="m-link {{ request()->routeIs('blogs') ? 'active' : '' }} {{ request()->routeIs('blogs.addBlogs') ? 'active' : '' }} {{ request()->routeIs('blogs.edit') ? 'active' : '' }}" data-bs-toggle="collapse" data-bs-target="#menu-blogs" href="javascript:void(0);">
                            <i class="icofont-truck-loaded fs-5"></i> <span>Blogs</span> <span class="arrow icofont-rounded-down ms-auto text-end fs-5"></span></a>
                            <!-- Menu: Sub menu ul -->
                            <ul class="sub-menu collapse" id="menu-blogs">
                                <li><a class="ms-link {{ request()->routeIs('blogs') ? 'active' : '' }}" href="{{ route('blogs') }}">Blogs List</a></li>
                                <li><a class="ms-link {{ request()->routeIs('blogs.addBlogs') ? 'active' : '' }}" href="{{ route('blogs.addBlogs') }}">Blogs Add</a></li>
                            </ul> 
                    </li>
                </ul>
                <!-- Menu: menu collepce btn -->
                <button type="button" class="btn btn-link sidebar-mini-btn text-light">
                    <span class="ms-2"><i class="icofont-bubble-right"></i></span>
                </button>
            </div>
        </div>                