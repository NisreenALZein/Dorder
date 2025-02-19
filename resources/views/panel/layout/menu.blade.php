<!-- BEGIN: Main Menu-->
<div class="main-menu menu-fixed menu-dark menu-accordion menu-shadow" data-scroll-to-active="true">
    <div class="navbar-header">
        <ul class="nav navbar-nav flex-row">
            <li class="nav-item mr-auto"><a class="navbar-brand" href="#">
                    <div class="brand-logo"><img class="logo" src="{{ asset('app-assets/images/logo/logo.png') }}" /></div>
                    <h2 class="brand-text mb-0">{{ config('app.name') }}</h2>
                </a></li>
            <li class="nav-item nav-toggle"><a class="nav-link modern-nav-toggle pr-0" data-toggle="collapse"><i class="bx bx-x d-block d-xl-none font-medium-4 primary"></i><i class="toggle-icon bx bx-disc font-medium-4 d-none d-xl-block primary" data-ticon="bx-disc"></i></a></li>
        </ul>
    </div>
    <div class="shadow-bottom"></div>
    <div class="main-menu-content">
<br><br>



        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation" data-icon-style="lines">
            
            <li class=" nav-item"><a href=""><i class="menu-livicon" data-icon="desktop"></i><span class="menu-title" data-i18n="Dashboard"> لوحة التحكم</span><span class="badge badge-light-danger badge-pill badge-round float-right mr-2"></span></a>
            <ul class="menu-content">
                    <li><a href="{{ route('customer.control')}}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item" data-i18n="Analytics"></span> اللوحة الرئيسية  </a>
                    </li>
                </ul>
 
        </li>
        </ul>       
           
<br>

<ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation" data-icon-style="lines">
            
            <li class=" nav-item"><a href=""><i class="menu-livicon" data-icon="map"></i><span class="menu-title" data-i18n="Dashboard"> المحافظات والمناطق </span><span class="badge badge-light-danger badge-pill badge-round float-right mr-2"></span></a>
            <ul class="menu-content">
                    <li class="active"><a href= ""><i class="bx bx-right-arrow-alt"></i><span class="menu-item" data-i18n=""></span> المحافظات</a>
                    <ul class="menu-content">
                    <li class="active"><a href=" {{ route('city.show') }}" ><i class="bx bx-right-arrow-alt"></i><span class="menu-item" data-i18n=""></span> عرض</a>
                    </li>
                    <li><a href=" {{ route('city.create') }}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item" data-i18n="Analytics"></span> اضافة </a>
                    </li>
                </ul>
            <br></li>
            <li class="active"><a href= ""><i class="bx bx-right-arrow-alt"></i><span class="menu-item" data-i18n=""></span> المناطق</a>
                    <ul class="menu-content">
                    <li class="active"><a href=" {{ route('area.show') }}" ><i class="bx bx-right-arrow-alt"></i><span class="menu-item" data-i18n=""></span> عرض</a>
                    </li>
                    <li><a href=" {{ route('area.create') }}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item" data-i18n="Analytics"></span> اضافة </a>
                    </li>
                </ul>
                    </li>
                </ul>
            </li>
        </ul>
<br>

<ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation" data-icon-style="lines">
            
            <li class=" nav-item"><a href=""><span  data-i18n="Dashboard"   class="bx bx-user mr-50"> مسؤولين التسويق</span><span class="badge badge-light-danger badge-pill badge-round float-right mr-2"></span></a>
                <ul class="menu-content">
                    <li class="active"><a href="{{route('monitor.show')}}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item" data-i18n=""></span>عرض</a>
                    </li>
                    <li><a href="{{route('monitor.create')}}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item" data-i18n="Analytics"></span>اضافة</a>
                    </li>
                </ul>
            </li>
        </ul>
<br>

<ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation" data-icon-style="lines">
            
            <li class=" nav-item"><a href=""><i class="menu-livicon" data-icon="car"></i><span class="menu-title" data-i18n="Dashboard"> المراسلين</span><span class="badge badge-light-danger badge-pill badge-round float-right mr-2"></span></a>
                <ul class="menu-content">
                    <li class="active"><a href="{{ route('delivery.show')}}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item" data-i18n=""></span>عرض</a>
                    </li>
                    <li><a href="{{ route('delivery.create')}} "><i class="bx bx-right-arrow-alt"></i><span class="menu-item" data-i18n="Analytics"></span>اضافة</a>
                    </li>
                </ul>
            </li>
        </ul>
<br>

<ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation" data-icon-style="lines">
            
            <li class=" nav-item"><a href=""><i class="menu-livicon" data-icon="shoppingCart-in"></i><span class="menu-title" data-i18n="Dashboard">  الاشتراكات</span><span class="badge badge-light-danger badge-pill badge-round float-right mr-2"></span></a>
                <ul class="menu-content">
                    <li class="active"><a href="{{ route('package.show')}}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item" data-i18n=""></span>عرض</a>
                    </li>
                    <li><a href="{{ route('package.create')}}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item" data-i18n="Analytics"></span>اضافة</a>
                    </li>
                </ul>
            </li>
            <br>
            <li class=" nav-item"><a href=""><span  class="bx bx-user mr-50" data-i18n="Dashboard">  مستخدمي التطبيق</span><span class="badge badge-light-danger badge-pill badge-round float-right mr-2"></span></a>
            <ul class="menu-content">
                    <li class="active"><a href="{{ route('customer.show')}}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item" data-i18n=""></span>عرض</a>
                    </li>
                    <li><a href="{{ route('customer.create')}}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item" data-i18n="Analytics"></span>اضافة</a>
                    </li>
                </ul>
            </li>
        </ul>
<br>
<ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation" data-icon-style="lines">
            
            <li class=" nav-item"><a href=""><i class="menu-livicon" data-icon="shoppingCart"></i><span class="menu-title" data-i18n="Dashboard"> الطلبات </span><span class="badge badge-light-danger badge-pill badge-round float-right mr-2"></span></a>
                <ul class="menu-content">
                    <li class="active"><a href="{{ route('order.show') }}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item" data-i18n=""></span>عرض</a>
                    </li>
                    <li><a href="{{route('order.create')}} "><i class="bx bx-right-arrow-alt"></i><span class="menu-item" data-i18n="Analytics"></span>اضافة</a>
                    </li>
                </ul>
            </li>
        </ul>
<br>    
      
       
<ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation" data-icon-style="lines">
            
            <li class=" nav-item"><a href=""><i class="menu-livicon" data-icon="gears"></i><span class="menu-title" data-i18n="Dashboard"> الخدمات </span><span class="badge badge-light-danger badge-pill badge-round float-right mr-2"></span></a>
                <ul class="menu-content">
                    <li class="active"><a href="{{route('rate_service.show')}}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item" data-i18n=""></span>عرض</a>
                    </li>
                    
                </ul>
            </li>
        </ul>
<br>

<ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation" data-icon-style="lines">
            
            <li class=" nav-item"><a href=""><i class="fas fa-cog" ></i><span class="menu-title" data-i18n="Dashboard"> &#9881; </span>الاعدادات<span class="badge badge-light-danger badge-pill badge-round float-right mr-2"></span></a>
                <ul class="menu-content">
                    <li class="active"><a href= ""><i class="bx bx-right-arrow-alt"></i><span class="menu-item" data-i18n=""></span>اوقات العمل</a>
                    <ul class="menu-content">
                    <li class="active"><a href=" {{ route('work_time.show') }}" ><i class="bx bx-right-arrow-alt"></i><span class="menu-item" data-i18n=""></span> عرض</a>
                    </li>
                   
                </ul>
                </li>
                    <li><a href=""><i class="bx bx-right-arrow-alt"></i><span class="menu-item" data-i18n="Analytics"></span>زمن السماح</a>
                    <ul class="menu-content">
                    <li class="active"><a href=" {{ route('setting.show') }}" ><i class="bx bx-right-arrow-alt"></i><span class="menu-item" data-i18n=""></span> عرض</a>
                    </li>
                    
                </ul>
                </li>
                </ul>
            </li>
        </ul>
<br>
       

      

        


   
    </div>

</div>
<!-- END: Main Menu-->
