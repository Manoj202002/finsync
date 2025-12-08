<!doctype html>


<!-- =========================================================
* Vuexy - Bootstrap Dashboard PRO | v3.0.0
==============================================================

* Product Page: https://themeforest.net/item/vuexy-vuejs-html-laravel-admin-dashboard-template/23328599
* Created by: Pixinvent

      * License: You must have a valid license purchased in order to legally use the theme for your project.
    
* Copyright Pixinvent (https://pixinvent.com)

=========================================================
 -->
<!-- beautify ignore:start -->
  


<html
  lang="en"
  class=" layout-navbar-fixed layout-menu-fixed layout-compact "
  
    dir="ltr" data-skin="default" data-bs-theme="light"
  
  data-assets-path="assets/"
  data-template="vertical-menu-template-semi-dark">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />
    <title>Demo: Dashboard - eCommerce | Vuexy - Bootstrap Dashboard PRO</title>
    
      <meta name="description" content="Vuexy is the best bootstrap 5 dashboard for responsive web apps. Streamline your app development process with ease." />
      <!-- Canonical SEO -->
      <meta name="keywords" content="Vuexy bootstrap dashboard, vuexy bootstrap 5 dashboard, themeselection, html dashboard, web dashboard, frontend dashboard, responsive bootstrap theme" />
      <meta property="og:title" content="Vuexy bootstrap Dashboard by Pixinvent" />
      <meta property="og:type" content="product" />
      <meta property="og:url" content="https://themeforest.net/item/vuexy-vuejs-html-laravel-admin-dashboard-template/23328599" />
      <meta property="og:image" content="https://pixinvent.com/wp-content/uploads/2023/06/vuexy-hero-image.png" />
      <meta property="og:description" content="Vuexy is the best bootstrap 5 dashboard for responsive web apps. Streamline your app development process with ease." />
      <meta property="og:site_name" content="Pixinvent" />
      <link rel="canonical" href="https://themeforest.net/item/vuexy-vuejs-html-laravel-admin-dashboard-template/23328599" />
    
    
      
      <script>
        (function (w, d, s, l, i) {
          w[l] = w[l] || [];
          w[l].push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' });
          var f = d.getElementsByTagName(s)[0],
            j = d.createElement(s),
            dl = l != 'dataLayer' ? '&l=' + l : '';
          j.async = true;
          j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
          f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-5J3LMKC');
      </script>
      
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('public/assets/img/favicon/favicon.svg') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&ampdisplay=swap" rel="stylesheet" />

    <link rel="stylesheet" href="{{ asset('public/assets/vendor/fonts/iconify-icons.css') }}" />

    
      
      <script src="{{ asset('public/assets/vendor/libs/@algolia/autocomplete-js.js') }}"></script>
    
    <!-- Core CSS -->
    <!-- build:css assets/vendor/css/theme.css  -->
    
    <link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/node-waves/node-waves.css') }}" />
    
      
      <link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/pickr/pickr-themes.css') }}" />
    
    <link rel="stylesheet" href="{{ asset('public/assets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/assets/vendor/css/custom.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/assets/css/demo.css') }}" />

    
    <!-- Vendors CSS -->
    
      <!--<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />-->
    
    <!-- endbuild -->

    <link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/apex-charts/apex-charts.css') }}" />
  <link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}" />
  <link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}" />
  <link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css') }}" />

    <!-- Page CSS -->
    <!--fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <!-- Helpers -->
    <script src="{{ asset('public/assets/vendor/js/helpers.js') }}"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    
      <!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  
      <script src="{{ asset('public/assets/vendor/js/template-customizer.js') }}"></script>-->
    
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    
      <script src="{{ asset('public/assets/js/config.js') }}"></script>
		@yield('styles')
  </head>

  <body>
    
      
      <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5J3LMKC" height="0" width="0" style="display: none; visibility: hidden"></iframe></noscript>
      
    
    <!-- Layout wrapper -->
  <div class="layout-wrapper layout-content-navbar  ">
    <div class="layout-container">
      
        




<!-- Menu -->

<aside id="layout-menu" class="layout-menu menu-vertical menu" data-bs-theme="dark">
  
  <div class="app-brand demo ">
    <a href="index.html" class="app-brand-link">
     
      <span class="app-brand-text demo menu-text fw-bold ms-3">Finsync</span>
    </a>

   
  </div>
   <div class="user-name-nav"> 
   <a href="#" >
      <img src="https://sigmadigitec.in/finsync/assets/admin/images/user_icon.png" height="32" width="32" class="me-2 rounded-circle" alt="User">
     <div class="d-flex  flex-column justify-content-start">
         <p class="mb-0"><strong>Selvi.S</strong></p>
       <span>C19030150 (2025 - 26)</span>
     </div> 
    </a>
   </div>
   

  <div class="menu-inner-shadow"></div>

  
    <ul class="menu-inner py-1">

   


  

  <!-- Family Profile -->
  <li class="menu-item">
    <a href="#" class="menu-link">
      <span>Family Profile</span>
    </a>
  </li>

  <!-- Books - Personal -->
  <li class="menu-item">
    <a href="javascript:void(0);" class="menu-link menu-toggle">
      <span>Books - Personal</span>
    </a>
    <ul class="menu-sub">

      <!-- Financials -->
      <li class="menu-item">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
          <i class="fa fa-inr me-2"></i><span>Financials</span>
        </a>
        <ul class="menu-sub">
          <li class="menu-item"><a href="#" class="menu-link">Bank Accounts</a></li>
          <li class="menu-item"><a href="#" class="menu-link">Co-Op / Post-Off Accounts</a></li>
          <li class="menu-item"><a href="#" class="menu-link">Credit Cards</a></li>
          <li class="menu-item"><a href="#" class="menu-link">Loan Accounts</a></li>
          <li class="menu-item"><a href="#" class="menu-link">Fixed Deposits</a></li>
          <li class="menu-item"><a href="#" class="menu-link">Recurring Deposits</a></li>
          <li class="menu-item"><a href="{{ url('financials/ewallet')}}" class="menu-link">E-Wallet</a></li>
        </ul>
      </li>

      <!-- Insurance -->
      <li class="menu-item">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
          <i class="fa fa-handshake-o me-2"></i><span>Insurance</span>
        </a>
        <ul class="menu-sub">
          <li class="menu-item"><a href="#" class="menu-link">Life Insurance</a></li>
          <li class="menu-item"><a href="#" class="menu-link">Loans against Insurance</a></li>
          <li class="menu-item"><a href="#" class="menu-link">Medical Insurance</a></li>
        </ul>
      </li>

      <!-- Property -->
      <li class="menu-item">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
          <i class="fa fa-home me-2"></i><span>Property</span>
        </a>
        <ul class="menu-sub">
          <li class="menu-item"><a href="#" class="menu-link">Immovable</a></li>
          <li class="menu-item"><a href="#" class="menu-link">House Property</a></li>
          <li class="menu-item"><a href="#" class="menu-link">Agricultural</a></li>
          <li class="menu-item"><a href="#" class="menu-link">Jewellery</a></li>
          <li class="menu-item"><a href="#" class="menu-link">Vehicle</a></li>
        </ul>
      </li>

      <!-- Securities -->
      <li class="menu-item">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
          <i class="fa fa-lock me-2"></i><span>Securities</span>
        </a>
        <ul class="menu-sub">
          <li class="menu-item"><a href="#" class="menu-link">Physical</a></li>
          <li class="menu-item"><a href="#" class="menu-link">Demat</a></li>
        </ul>
      </li>

      <li class="menu-item"><a href="#" class="menu-link"><i class="fa fa-bank me-2"></i><span>Firm-LLP-AOP</span></a></li>
      <li class="menu-item"><a href="#" class="menu-link"><i class="fa fa-money me-2"></i><span>Salary</span></a></li>
      <li class="menu-item"><a href="#" class="menu-link"><i class="fa fa-plus-square me-2"></i><span>Miscellaneous</span></a></li>

      <!-- Manual Rqmts -->
      <li class="menu-item">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
          <i class="fa fa-lock me-2"></i><span>Manual Rqmts</span>
        </a>
        <ul class="menu-sub">
          <li class="menu-item"><a href="#" class="menu-link">Current Year info</a></li>
          <li class="menu-item"><a href="#" class="menu-link">Master info</a></li>
        </ul>
      </li>

      <li class="menu-item"><a href="#" class="menu-link"><i class="fa fa-edit me-2"></i><span>Service Tracker</span></a></li>
    </ul>
  </li>

  <!-- IT Filing -->
  <li class="menu-item">
    <a href="javascript:void(0);" class="menu-link menu-toggle">
      <span>IT Filing</span>
    </a>
    <ul class="menu-sub">
      <li class="menu-item"><a href="#" class="menu-link">Tax Payments</a></li>
      <li class="menu-item"><a href="#" class="menu-link">Filed Documents</a></li>
      <li class="menu-item"><a href="#" class="menu-link">Service Tracker</a></li>
      <li class="menu-item"><a href="#" class="menu-link">Filing Tracker</a></li>
    </ul>
  </li>

  <!-- FS Audit -->
  <li class="menu-item">
    <a href="javascript:void(0);" class="menu-link menu-toggle">
      <span>FS Audit</span>
    </a>
    <ul class="menu-sub">
      <li class="menu-item"><a href="#" class="menu-link">Confirmation Tracker</a></li>
      <li class="menu-item"><a href="#" class="menu-link">FS Audit Rqmts</a></li>
    </ul>
  </li>

  <!-- Reports -->
  <li class="menu-item">
    <a href="javascript:void(0);" class="menu-link menu-toggle">
      <span>Reports</span>
    </a>
    <ul class="menu-sub">
      <li class="menu-item"><a href="#" class="menu-link">Current year Reports</a></li>
      <li class="menu-item"><a href="#" class="menu-link">Master Info Reports</a></li>
    </ul>
  </li>
</ul>

    

    
  
</aside>

<div class="menu-mobile-toggler d-xl-none rounded-1">
  <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large text-bg-secondary p-2 rounded-1">
    <i class="ti tabler-menu icon-base"></i>
    <i class="ti tabler-chevron-right icon-base"></i>
  </a>
</div>
<!-- / Menu -->

      

      <!-- Layout container -->
      <div class="layout-page">
        
          



<!-- Navbar -->

  <nav class="layout-navbar container-xxl navbar-detached navbar navbar-expand-xl align-items-center bg-navbar-theme" id="layout-navbar">




  <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0   d-xl-none ">
    <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
      <i class="icon-base ti tabler-menu-2 icon-md"></i>
    </a>
  </div>


<div class="navbar-nav-right d-flex align-items-center justify-content-end" id="navbar-collapse">
  
    <!-- Search -->
    <div class="navbar-nav align-items-center">
      <div class="nav-item navbar-search-wrapper px-md-0 px-2 mb-0">
        <a class="nav-item nav-link search-toggler d-flex align-items-center px-0" href="javascript:void(0);">
          <span class="d-inline-block text-body-secondary fw-normal" id="autocomplete"></span>
        </a>
      </div>
    </div>

    <!-- /Search -->
  
  

  

  <ul class="navbar-nav flex-row align-items-center ms-md-auto">
    

      
      
      <!--  <li class="nav-item dropdown-language dropdown me-2 me-xl-0">-->
      <!--    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">-->
      <!--      <i class="icon-base ti tabler-language icon-22px text-heading"></i>-->
      <!--    </a>-->
      <!--    <ul class="dropdown-menu dropdown-menu-end">-->
      <!--      <li>-->
      <!--        <a class="dropdown-item" href="javascript:void(0);" data-language="en" data-text-direction="ltr">-->
      <!--          <span>English</span>-->
      <!--        </a>-->
      <!--      </li>-->
      <!--      <li>-->
      <!--        <a class="dropdown-item" href="javascript:void(0);" data-language="fr" data-text-direction="ltr">-->
      <!--          <span>French</span>-->
      <!--        </a>-->
      <!--      </li>-->
      <!--      <li>-->
      <!--        <a class="dropdown-item" href="javascript:void(0);" data-language="ar" data-text-direction="rtl">-->
      <!--          <span>Arabic</span>-->
      <!--        </a>-->
      <!--      </li>-->
      <!--      <li>-->
      <!--        <a class="dropdown-item" href="javascript:void(0);" data-language="de" data-text-direction="ltr">-->
      <!--          <span>German</span>-->
      <!--        </a>-->
      <!--      </li>-->
      <!--    </ul>-->
      <!--  </li>-->
       
      

      
     
      <!--  <li class="nav-item dropdown">-->
      <!--    <a class="nav-link dropdown-toggle hide-arrow btn btn-icon btn-text-secondary rounded-pill" id="nav-theme" href="javascript:void(0);" data-bs-toggle="dropdown">-->
      <!--      <i class="icon-base ti tabler-sun icon-22px theme-icon-active text-heading"></i>-->
      <!--      <span class="d-none ms-2" id="nav-theme-text">Toggle theme</span>-->
      <!--    </a>-->
      <!--    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="nav-theme-text">-->
      <!--      <li>-->
      <!--        <button type="button" class="dropdown-item align-items-center active" data-bs-theme-value="light" aria-pressed="false">-->
      <!--          <span><i class="icon-base ti tabler-sun icon-22px me-3" data-icon="sun"></i>Light</span>-->
      <!--        </button>-->
      <!--      </li>-->
      <!--      <li>-->
      <!--        <button type="button" class="dropdown-item align-items-center" data-bs-theme-value="dark" aria-pressed="true">-->
      <!--          <span><i class="icon-base ti tabler-moon-stars icon-22px me-3" data-icon="moon-stars"></i>Dark</span>-->
      <!--        </button>-->
      <!--      </li>-->
      <!--      <li>-->
      <!--        <button type="button" class="dropdown-item align-items-center" data-bs-theme-value="system" aria-pressed="false">-->
      <!--          <span><i class="icon-base ti tabler-device-desktop-analytics icon-22px me-3" data-icon="device-desktop-analytics"></i>System</span>-->
      <!--        </button>-->
      <!--      </li>-->
      <!--    </ul>-->
      <!--  </li>-->
        
      

     
      <li class="nav-item dropdown-shortcuts navbar-dropdown dropdown">
        <a class="nav-link dropdown-toggle hide-arrow btn btn-icon btn-text-secondary rounded-pill" href="javascript:void(0);" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
          <i class="icon-base ti tabler-mail-opened text-heading"></i>
        </a>
          <ul class="dropdown-menu dropdown-menu-end p-0">
          <li class="dropdown-menu-header border-bottom">
            <div class="dropdown-header d-flex align-items-center py-3">
              <h6 class="mb-0 me-auto">Messages</h6>
              
            </div>
          </li>
          <li class="dropdown-notifications-list scrollable-container">
            <ul class="list-group list-group-flush">
              <li class="list-group-item list-group-item-action dropdown-notifications-item">
                <div class="d-flex">
                  <div class="flex-shrink-0 me-3">
                    <div class="avatar">
                      <img src="{{ asset('public/assets/img/avatars/1.jpg') }}" alt class="rounded-circle" />
                    </div>
                  </div>
                  <div class="flex-grow-1">
                    <h6 class="small mb-1">Congratulation Lettie 🎉</h6>
                    <small class="mb-1 d-block text-body">Won the monthly best seller gold badge</small>
                    <small class="text-body-secondary">1h ago</small>
                  </div>
                  <div class="flex-shrink-0 dropdown-notifications-actions">
                    <a href="javascript:void(0)" class="dropdown-notifications-read"><span class="badge badge-dot"></span></a>
                    <a href="javascript:void(0)" class="dropdown-notifications-archive"><span class="icon-base ti tabler-x"></span></a>
                  </div>
                </div>
              </li>
              <li class="list-group-item list-group-item-action dropdown-notifications-item">
                <div class="d-flex">
                  <div class="flex-shrink-0 me-3">
                    <div class="avatar">
                      <span class="avatar-initial rounded-circle bg-label-danger">CF</span>
                    </div>
                  </div>
                  <div class="flex-grow-1">
                    <h6 class="mb-1 small">Charles Franklin</h6>
                    <small class="mb-1 d-block text-body">Accepted your connection</small>
                    <small class="text-body-secondary">12hr ago</small>
                  </div>
                  <div class="flex-shrink-0 dropdown-notifications-actions">
                    <a href="javascript:void(0)" class="dropdown-notifications-read"><span class="badge badge-dot"></span></a>
                    <a href="javascript:void(0)" class="dropdown-notifications-archive"><span class="icon-base ti tabler-x"></span></a>
                  </div>
                </div>
              </li>
              <li class="list-group-item list-group-item-action dropdown-notifications-item marked-as-read">
                <div class="d-flex">
                  <div class="flex-shrink-0 me-3">
                    <div class="avatar">
                      <img src="{{ asset('public/assets/img/avatars/2') }}" alt class="rounded-circle" />
                    </div>
                  </div>
                  <div class="flex-grow-1">
                    <h6 class="mb-1 small">New Message ✉️</h6>
                    <small class="mb-1 d-block text-body">You have new message from Natalie</small>
                    <small class="text-body-secondary">1h ago</small>
                  </div>
                  <div class="flex-shrink-0 dropdown-notifications-actions">
                    <a href="javascript:void(0)" class="dropdown-notifications-read"><span class="badge badge-dot"></span></a>
                    <a href="javascript:void(0)" class="dropdown-notifications-archive"><span class="icon-base ti tabler-x"></span></a>
                  </div>
                </div>
              </li>
              
            </ul>
          </li>
          <li class="border-top">
            <div class="d-grid p-4">
              <a class="btn btn-primary btn-sm d-flex" href="javascript:void(0);">
                <small class="align-middle">View all notifications</small>
              </a>
            </div>
          </li>
        </ul>
      </li>
      

     
      <li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-5">
        <a class="nav-link dropdown-toggle hide-arrow btn btn-icon btn-text-secondary rounded-pill" href="javascript:void(0);" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
          <span class="position-relative">
            <i class="icon-base ti tabler-bell icon-22px text-heading"></i>
            <span class="badge rounded-pill bg-danger badge-dot badge-notifications border"></span>
          </span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end p-0">
          <li class="dropdown-menu-header border-bottom">
            <div class="dropdown-header d-flex align-items-center py-3">
              <h6 class="mb-0 me-auto">Notification</h6>
              
            </div>
          </li>
          <li class="dropdown-notifications-list scrollable-container">
            <ul class="list-group list-group-flush">
              <li class="list-group-item list-group-item-action dropdown-notifications-item">
                <div class="d-flex">
                  <div class="flex-shrink-0 me-3">
                    <div class="avatar">
                      <img src="{{ asset('public/assets/img/avatars/1.png') }}" alt class="rounded-circle" />
                    </div>
                  </div>
                  <div class="flex-grow-1">
                    <h6 class="small mb-1">Congratulation Lettie 🎉</h6>
                    <small class="mb-1 d-block text-body">Won the monthly best seller gold badge</small>
                    <small class="text-body-secondary">1h ago</small>
                  </div>
                  <div class="flex-shrink-0 dropdown-notifications-actions">
                    <a href="javascript:void(0)" class="dropdown-notifications-read"><span class="badge badge-dot"></span></a>
                    <a href="javascript:void(0)" class="dropdown-notifications-archive"><span class="icon-base ti tabler-x"></span></a>
                  </div>
                </div>
              </li>
              <li class="list-group-item list-group-item-action dropdown-notifications-item">
                <div class="d-flex">
                  <div class="flex-shrink-0 me-3">
                    <div class="avatar">
                      <span class="avatar-initial rounded-circle bg-label-danger">CF</span>
                    </div>
                  </div>
                  <div class="flex-grow-1">
                    <h6 class="mb-1 small">Charles Franklin</h6>
                    <small class="mb-1 d-block text-body">Accepted your connection</small>
                    <small class="text-body-secondary">12hr ago</small>
                  </div>
                  <div class="flex-shrink-0 dropdown-notifications-actions">
                    <a href="javascript:void(0)" class="dropdown-notifications-read"><span class="badge badge-dot"></span></a>
                    <a href="javascript:void(0)" class="dropdown-notifications-archive"><span class="icon-base ti tabler-x"></span></a>
                  </div>
                </div>
              </li>
              <li class="list-group-item list-group-item-action dropdown-notifications-item marked-as-read">
                <div class="d-flex">
                  <div class="flex-shrink-0 me-3">
                    <div class="avatar">
                      <img src="{{ asset('public/assets/img/avatars/2') }}" alt class="rounded-circle" />
                    </div>
                  </div>
                  <div class="flex-grow-1">
                    <h6 class="mb-1 small">New Message ✉️</h6>
                    <small class="mb-1 d-block text-body">You have new message from Natalie</small>
                    <small class="text-body-secondary">1h ago</small>
                  </div>
                  <div class="flex-shrink-0 dropdown-notifications-actions">
                    <a href="javascript:void(0)" class="dropdown-notifications-read"><span class="badge badge-dot"></span></a>
                    <a href="javascript:void(0)" class="dropdown-notifications-archive"><span class="icon-base ti tabler-x"></span></a>
                  </div>
                </div>
              </li>
              
            </ul>
          </li>
          <li class="border-top">
            <div class="d-grid p-4">
              <a class="btn btn-primary btn-sm d-flex" href="javascript:void(0);">
                <small class="align-middle">View all notifications</small>
              </a>
            </div>
          </li>
        </ul>
      </li>
      

      <!-- User -->
      <li class="nav-item navbar-dropdown dropdown-user dropdown avatar-top">
        <a class="nav-link dropdown-toggle hide-arrow avatar-w-name p-0" href="javascript:void(0);" data-bs-toggle="dropdown">
            <h6 class="mb-0">John Doe</h6>
          <div class="avatar avatar-online">
            <img src="{{ asset('public/assets/img/avatars/1.png') }}" alt class="rounded-circle" />
          </div>
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
          <li>
            <a class="dropdown-item mt-0" href="pages-account-settings-account.html">
              <div class="d-flex align-items-center">
                <div class="flex-shrink-0 me-2">
                  <div class="avatar avatar-online">
                    <img src="{{ asset('public/assets/img/avatars/1.png') }}" alt class="rounded-circle" />
                  </div>
                </div>
                <div class="flex-grow-1">
                  <h6 class="mb-0">John Doe</h6>
                  <small class="text-body-secondary">Admin</small>
                </div>
              </div>
            </a>
          </li>
          <li>
            <div class="dropdown-divider my-1 mx-n2"></div>
          </li>
          <li>
            <a class="dropdown-item" href="pages-profile-user.html"> <i class="icon-base ti tabler-user me-3 icon-md"></i><span class="align-middle">My Profile</span> </a>
          </li>
          <li>
            <a class="dropdown-item" href="pages-account-settings-account.html"> <i class="icon-base ti tabler-settings me-3 icon-md"></i><span class="align-middle">Settings</span> </a>
          </li>
          <li>
            <a class="dropdown-item" href="pages-account-settings-billing.html">
              <span class="d-flex align-items-center align-middle">
                <i class="flex-shrink-0 icon-base ti tabler-file-dollar me-3 icon-md"></i><span class="flex-grow-1 align-middle">Billing</span>
                <span class="flex-shrink-0 badge bg-danger d-flex align-items-center justify-content-center">4</span>
              </span>
            </a>
          </li>
          <li>
            <div class="dropdown-divider my-1 mx-n2"></div>
          </li>
          <li>
            <a class="dropdown-item" href="pages-pricing.html"> <i class="icon-base ti tabler-currency-dollar me-3 icon-md"></i><span class="align-middle">Pricing</span> </a>
          </li>
          <li>
            <a class="dropdown-item" href="pages-faq.html"> <i class="icon-base ti tabler-question-mark me-3 icon-md"></i><span class="align-middle">FAQ</span> </a>
          </li>
          <li>
            <div class="d-grid px-2 pt-2 pb-1">
              <a class="btn btn-sm btn-danger d-flex" href="auth-login-cover.html" target="_blank">
                <small class="align-middle">Logout</small>
                <i class="icon-base ti tabler-logout ms-2 icon-14px"></i>
              </a>
            </div>
          </li>
        </ul>
      </li>
      <!--/ User -->
    
  </ul>
</div>
</nav>

<!-- / Navbar -->

        
		<!-- Content wrapper -->
        <div class="content-wrapper">
			<!-- Content -->
			@yield('content')
			<!-- / Content -->

          
            

            <!-- Footer -->
            <footer class="content-footer footer bg-footer-theme">
              <div class="container-xxl">
                <div class="footer-container d-flex align-items-center justify-content-between py-4 flex-md-row flex-column">
                  <div class="text-body">
                    &#169;
                    <script>
                      document.write(new Date().getFullYear());
                    </script>
                    All rights reserved Finsync | Developed By <a href="https://www.mindmade.in" target="_blank" class="footer-link">Mindmade</a>
                  </div>
            
                </div>
              </div>
            </footer>
            <!-- / Footer -->

          
          <div class="content-backdrop fade"></div>
        </div>
        <!-- Content wrapper -->
      </div>
      <!-- / Layout page -->
    </div>

    
      
      <!-- Overlay -->
      <div class="layout-overlay layout-menu-toggle"></div>
    
    
      <!-- Drag Target Area To SlideIn Menu On Small Screens -->
      <div class="drag-target"></div>
    
  </div>
  <!-- / Layout wrapper -->

    

    

    

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/theme.js  -->
    
    
      <script src="{{ asset('public/assets/vendor/libs/jquery/jquery.js') }}"></script>
    
    <script src="{{ asset('public/assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('public/assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('public/assets/vendor/libs/node-waves/node-waves.js') }}"></script>

    
      
      <script src="{{ asset('public/assets/vendor/libs/pickr/pickr.js') }}"></script>
    

    
      <script src="{{ asset('public/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
      
        
        <script src="{{ asset('public/assets/vendor/libs/hammer/hammer.js') }}"></script>
        
          <script src="{{ asset('public/assets/vendor/libs/i18n/i18n.js') }}"></script>
        
      
      <script src="{{ asset('public/assets/vendor/js/menu.js') }}"></script>
    
    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="{{ asset('public/assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
  <script src="{{ asset('public/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>

    <!-- Main JS -->
    
      <script src="{{ asset('public/assets/js/main.js') }}"></script>
    

    <!-- Page JS -->
    <script src="{{ asset('public/assets/js/app-ecommerce-dashboard.js') }}"></script>
    @yield('scripts')
  </body>
</html>

  <!-- beautify ignore:end -->