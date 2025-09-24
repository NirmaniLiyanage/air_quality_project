 <div class="leftside-menu">

     <!-- Brand Logo Light -->
     <a href="index.html" class="logo logo-light">
         <span class="logo-lg fw-bold" style="font-size: 28px;">
             AQMS
             {{-- <img src="assets/images/logo.png" alt="logo"> --}}
         </span>
         <span class="logo-sm">
             {{-- <img src="assets/images/logo-sm.png" alt="small logo"> --}}
         </span>
     </a>

     <!-- Sidebar -left -->
     <div class="h-100" id="leftside-menu-container" data-simplebar>
         <!--- Sidemenu -->
         <ul class="side-nav">

             <li class="side-nav-title">Main</li>

             <li class="side-nav-item">
                 <a href="/dashboard" class="side-nav-link">
                     <i class="ri-dashboard-3-line"></i>
                     <span class="badge bg-success float-end"></span>
                     <span> Dashboard </span>
                 </a>
             </li>


             <li class="side-nav-title">Components</li>

             <li class="side-nav-item">
                 <a data-bs-toggle="collapse" href="#sidebarBaseUI" aria-expanded="true" aria-controls="sidebarBaseUI"
                     class="side-nav-link">
                     <i class="ri-briefcase-line"></i>
                     <span> Sensors </span>
                     <span class="menu-arrow"></span>
                 </a>
                 <div class="collapse show" id="sidebarBaseUI">
                     <ul class="side-nav-second-level">
                         <li>
                             <a href="/readings">Sensor Readings</a>
                         </li>

                     </ul>
                 </div>
             </li>

             @if (Auth::check() && Auth::user()->role === 'admin')
                 <li class="side-nav-item">
                     <a data-bs-toggle="collapse" href="#sidebarExtendedUI" aria-expanded="true"
                         aria-controls="sidebarExtendedUI" class="side-nav-link">
                         <i class="ri-compasses-2-line"></i>
                         <span> Configurations </span>
                         <span class="menu-arrow"></span>
                     </a>
                     <div class="collapse show" id="sidebarExtendedUI">
                         <ul class="side-nav-second-level">
                             <li>
                                 <a href="/device">Device</a>
                             </li>
                             <li>
                                 <a href="/user">User</a>
                             </li>

                         </ul>
                     </div>
                 </li>
             @endif

             <li class="side-nav-item">
                 <a data-bs-toggle="collapse" href="#sidebarIcons" aria-expanded="true" aria-controls="sidebarIcons"
                     class="side-nav-link">
                     <i class="ri-pencil-ruler-2-line"></i>
                     <span> Reports </span>
                     <span class="menu-arrow"></span>
                 </a>
                 <div class="collapse show" id="sidebarIcons">
                     <ul class="side-nav-second-level">
                         <li>
                             <a href="/analysed-reading">Analysed Data Report</a>
                         </li>
                         <li>
                             <a href="/aqi-report">Air Quality Index Report</a>
                         </li>

                     </ul>
                 </div>
             </li>

             <li class="side-nav-item">
                 <a data-bs-toggle="collapse" href="#sidebarCharts" aria-expanded="true" aria-controls="sidebarCharts"
                     class="side-nav-link">
                     <i class="ri-donut-chart-fill"></i>
                     <span> Visual Representations </span>
                     <span class="menu-arrow"></span>
                 </a>
                 <div class="collapse show" id="sidebarCharts">
                     <ul class="side-nav-second-level">
                         <li>
                             <a href="/device-map">Map</a>
                         </li>
                         <li>
                             <a href="/sensor-reading-chart">Sensor Readings Chart</a>
                         </li>
                         <li>
                             <a href="/forecast">Forcast</a>
                         </li>

                     </ul>
                 </div>
             </li>


         </ul>
         <!--- End Sidemenu -->

         <div class="clearfix"></div>
     </div>
 </div>
