 <div class="sidebar" id="sidebar">
     <div class="brand">
         <i class="fas fa-leaf"></i><span class="d-none d-lg-inline"> Dream Valley</span>
     </div>
     <nav>
         @auth
             <a href="{{ route('admin.dashboard') }}" class="nav-link @if (request()->routeIs('admin.dashboard')) active @endif">
                 <i class="fas fa-tachometer-alt"></i> Dashboard
             </a>

             <a href="{{ route('admin.notices.index') }}" class="nav-link @if (request()->routeIs('admin.notices.*')) active @endif">
                 <i class="fas fa-bullhorn"></i> Notices
             </a>

             <a href="{{ route('admin.pages.index') }}" class="nav-link @if (request()->routeIs('admin.pages.*')) active @endif">
                 <i class="fas fa-file-alt"></i> Pages
             </a>

             <a href="{{ route('admin.class-routines.index') }}" class="nav-link @if (request()->routeIs('admin.class-routines.*')) active @endif">
                 <i class="fas fa-calendar-alt"></i> Class Routines
             </a>

             @if (auth()->user()->hasRole(['superadmin', 'admin']))
                 <a href="{{ route('admin.academic-holidays.index') }}" class="nav-link @if (request()->routeIs('admin.academic-holidays.*')) active @endif">
                     <i class="fas fa-calendar-check"></i> Academic Calendar
                 </a>
                 <a href="{{ route('admin.users.index') }}"
                     class="nav-link @if (request()->routeIs('admin.users.*')) active @endif">
                     <i class="fas fa-users"></i> Users
                 </a>
                 <a href="{{ route('admin.roles.index') }}"
                     class="nav-link @if (request()->routeIs('admin.roles.*')) active @endif">
                     <i class="fas fa-shield-alt"></i> Roles
                 </a>
                 <a href="{{ route('admin.permissions.index') }}"
                     class="nav-link @if (request()->routeIs('admin.permissions.*')) active @endif">
                     <i class="fas fa-key"></i> Permissions
                 </a>
                 {{-- Sliders --}}
                 <a href="{{ route('admin.sliders.index') }}"
                     class="nav-link @if (request()->routeIs('admin.sliders.*')) active @endif">
                     <i class="fas fa-images"></i> Sliders
                 </a>
                 {{-- Founders --}}
                 <a href="{{ route('admin.founders.index') }}"
                     class="nav-link @if (request()->routeIs('admin.founders.*')) active @endif">
                     <i class="fas fa-user-tie"></i> Founders
                 </a>
                 {{-- Teachers --}}
                 <a href="{{ route('admin.teachers.index') }}"
                     class="nav-link @if (request()->routeIs('admin.teachers.*')) active @endif">
                     <i class="fas fa-chalkboard-teacher"></i> Teachers
                 </a>
                 {{-- event categories --}}
                 <a href="{{ route('admin.event-categories.index') }}"
                     class="nav-link @if (request()->routeIs('admin.event-categories.*')) active @endif">
                     <i class="fas fa-list"></i> Event Categories
                 </a>
                 {{-- event --}}
                 <a href="{{ route('admin.events.index') }}"
                     class="nav-link @if (request()->routeIs('admin.events.*')) active @endif">
                     <i class="fas fa-calendar-alt"></i> Events
                 </a>
                 {{-- Gallery --}}
                 <a href="{{ route('admin.galleries.index') }}"
                     class="nav-link @if (request()->routeIs('admin.galleries.*')) active @endif">
                     <i class="fas fa-photo-video"></i> Gallery
                 </a>
                 {{-- Album --}}
                 <a href="{{ route('admin.albums.index') }}"
                     class="nav-link @if (request()->routeIs('admin.albums.*')) active @endif">
                     <i class="fas fa-images"></i> Albums
                 </a>
                {{-- Video Gallery --}}
                <a href="{{ route('admin.videos.index') }}"
                    class="nav-link @if (request()->routeIs('admin.videos.*')) active @endif">
                    <i class="fas fa-video"></i> Videos
                </a>
                 {{-- Job Career --}}
                    <a href="{{ route('admin.career-jobs.index') }}"
                        class="nav-link @if (request()->routeIs('admin.careers.*')) active @endif">
                        <i class="fas fa-briefcase"></i> Careers
                    </a>
                {{-- Job Application --}}
                    <a href="{{ route('admin.job-applications.index') }}"
                        class="nav-link @if (request()->routeIs('admin.job-applications.*')) active @endif">
                        <i class="fas fa-file-alt"></i> Job Applications
                    </a>
                    {{-- Online Admission --}}
                    <a href="{{ route('admin.admissions.index') }}"
                        class="nav-link @if (request()->routeIs('admin.admissions.*')) active @endif">
                        <i class="fas fa-user-graduate"></i> Admissions
                    </a>
                    {{-- App settings --}}
                    <a href="{{ route('admin.settings.edit') }}"
                        class="nav-link @if (request()->routeIs('admin.settings.*')) active @endif">
                        <i class="fas fa-cogs"></i> Settings
                    </a>
             @endif

             @if (auth()->user()->hasRole('teacher'))
                 <a href="#classes" class="nav-link">
                     <i class="fas fa-book"></i> Classes
                 </a>
                 <a href="#assignments" class="nav-link">
                     <i class="fas fa-tasks"></i> Assignments
                 </a>
             @endif

             @if (auth()->user()->hasRole('student'))
                 <a href="#courses" class="nav-link">
                     <i class="fas fa-graduation-cap"></i> Courses
                 </a>
                 <a href="#submissions" class="nav-link">
                     <i class="fas fa-file-upload"></i> Submissions
                 </a>
             @endif

             @if (auth()->user()->hasRole('parent'))
                 <a href="#children" class="nav-link">
                     <i class="fas fa-child"></i> Children
                 </a>
                 <a href="#reports" class="nav-link">
                     <i class="fas fa-chart-bar"></i> Reports
                 </a>
             @endif
         @endauth
     </nav>
 </div>
