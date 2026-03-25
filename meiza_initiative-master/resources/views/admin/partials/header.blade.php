<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
       <link href="images/logo.png" rel="icon">
        <link href="images/logo.png" rel="apple-touch-icon">
        <title>Meiza Initiative</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" />
        <link href="{{asset('asset2/css/styles.css')}}" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.1.0/js/all.js" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <!-- Navbar Brand-->
            <a class="navbar-brand ps-3" href="/" style="font-family: raleway">
                <img src="images/logo.png" style="width: 50px; height: auto" alt="">
            Admin Page    
            </a>
            <!-- Sidebar Toggle-->
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
            <!-- Navbar Search-->
            <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
                <div class="input-group">
                    <!-- <input class="form-control" type="text" placeholder="Search for..." aria-label="Search for..." aria-describedby="btnNavbarSearch" style="visibility: visible"/> -->
                    <!-- <button class="btn btn-primary" id="btnNavbarSearch" type="button"><i class="fas fa-search"></i></button> -->
                </div>
            </form>
            <!-- Navbar-->
            <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="/user/profile">Settings</a></li>
                        <li><a class="dropdown-item" href="#!">Activity Log</a></li>
                        <li><hr class="dropdown-divider" /></li>
                        <li>
                        <form method="POST" action="{{ route('logout') }}">
							@csrf
							<div class="dropdown-item">
									<a  href="{{ route('logout') }}" onclick="event.preventDefault();
												this.closest('form').submit(); " role="button">
										<i class="fa-solid fa-right-from-bracket"></i> 
										Logout
									</a>
								</div>
						</form>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <!-- <div class="sb-sidenav-menu-heading">Home</div> -->
                            <a class="nav-link" href="/" style="font-family: raleway">
                                <div class="sb-nav-link-icon">
                                    <i class="fas fa-home"></i>
                                </div>
                                Home Page
                            </a>

                            <a class="nav-link" href="/dashboard" style="font-family: raleway">
                                <div class="sb-nav-link-icon">
                                    <i class="fa fa-list-alt"></i>
                                </div>
                                Dashboard
                            </a>

                            <a class="nav-link collapsed" href="/category" style="font-family: raleway">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                 Create Category
                            </a>

                            <a class="nav-link collapsed" href="/post_news" style="font-family: raleway">
                            <div class="sb-nav-link-icon">
                                <i class="fa fa-paper-plane"></i>
                            </div>
                                 Create Post
                            </a>

                            <a class="nav-link collapsed" href="/news" style="font-family: raleway">
                            <div class="sb-nav-link-icon">
                                <i class="fas fa-newspaper"></i>
                            </div>
                                 View Post
                            </a>

                            <a class="nav-link collapsed" href="/user" style="font-family: raleway">
                            <div class="sb-nav-link-icon">
                                <i class="fas fa-user-circle"></i>
                            </div>
                                 Roles of users
                            </a>

                            <div class="sb-sidenav-menu-heading" style="font-family: raleway">Profile setting</div>
                            <a class="nav-link" href="/user/profile">
                                <div class="sb-nav-link-icon">
                                    <i class="fas fa-gear"></i>
                                </div>
                                Profile settings
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <a  class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault();
                                            this.closest('form').submit(); " role="button">
                                    <i class="fas fa-sign-out"></i>
                                    Logout
                                </a>
						    </form>

                        </div>
                    </div>
                </nav>
            </div>