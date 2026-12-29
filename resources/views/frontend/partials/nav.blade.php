   <nav class="navbar navbar-expand-lg stacky-top navbar-custom">
        <div class="container">
            <a class="navbar-brand d-lg-none" href="{{ route('home') }}">
                <img src="{{ asset('/storage/uploads/settings/'.$settings['logo_light']) }}" alt="DVS Logo">
            </a>
            <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNavbar" aria-controls="mobileNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse d-none d-lg-flex" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}"><i class="fas fa-home"></i> {{ app()->getLocale() === 'bn' ? 'হোম' : 'Home' }}</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-info-circle"></i> {{ app()->getLocale() === 'bn' ? 'আমাদের সম্পর্কে' : 'About Us' }}
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('history') }}"><i class="fas fa-history"></i> {{ app()->getLocale() === 'bn' ? 'প্রতিষ্ঠানের ইতিহাস' : 'Institution History' }}</a></li>
                            <li><a class="dropdown-item" href="{{ route('governing-body') }}"><i class="fas fa-users"></i> {{ app()->getLocale() === 'bn' ? 'গভর্নিং বডি' : 'Governing Body' }}</a></li>
                            <li><a class="dropdown-item" href="{{ route('teachers') }}"><i class="fas fa-chalkboard-user"></i> {{ app()->getLocale() === 'bn' ? 'শিক্ষক তথ্য' : 'Teachers Information' }}</a></li>
                            <li><a class="dropdown-item" href="{{ route('staff') }}"><i class="fas fa-user-group"></i> {{ app()->getLocale() === 'bn' ? 'স্টাফ তথ্য' : 'Staff Information' }}</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-book"></i> {{ app()->getLocale() === 'bn' ? 'একাডেমিক' : 'Academic' }}
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('calendar-school') }}"><i class="fas fa-calendar-alt"></i> {{ app()->getLocale() === 'bn' ? 'একাডেমিক ক্যালেন্ডার (স্কুল)' : 'Academic Calendar (School)' }}</a></li>
                            <li><a class="dropdown-item" href="{{ route('academic-result-school') }}"><i class="fas fa-award"></i> {{ app()->getLocale() === 'bn' ? 'একাডেমিক রেজাল্ট (স্কুল)' : 'Academic Result (School)' }}</a></li>
                            <li><a class="dropdown-item" href="{{ route('class-routine') }}"><i class="fas fa-clock"></i> {{ app()->getLocale() === 'bn' ? 'ক্লাস রুটিন' : 'Class Routine' }}</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('notice') }}"><i class="fas fa-bell"></i> {{ app()->getLocale() === 'bn' ? 'নোটিশ বোর্ড' : 'Notice Board' }}</a>
                    </li>
                    {{-- <li class="nav-item">
                        <a class="nav-link" href="{{ route('message-chairman') }}"><i class="fas fa-user-tie"></i> {{ app()->getLocale() === 'bn' ? 'পরিচালকের বার্তা' : "Chairman's Message" }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('career') }}"><i class="fas fa-briefcase"></i> {{ app()->getLocale() === 'bn' ? 'ক্যারিয়ার পোর্টাল' : 'Career Portal' }}</a>
                    </li> --}}
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('students') }}"><i class="fas fa-graduation-cap"></i> {{ app()->getLocale() === 'bn' ? 'শিক্ষার্থীর তথ্য' : 'Student Information' }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admission') }}"><i class="fas fa-user-graduate"></i> {{ app()->getLocale() === 'bn' ? 'অনলাইন ভর্তি' : 'Online Admission' }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('gallery') }}"><i class="fas fa-images"></i> {{ app()->getLocale() === 'bn' ? 'গ্যালারি' : 'Gallery' }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contact') }}"><i class="fas fa-phone"></i> {{ app()->getLocale() === 'bn' ? 'যোগাযোগ' : 'Contact' }}</a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="mobileNavbar" aria-labelledby="mobileNavbarLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="mobileNavbarLabel">{{ app()->getLocale() === 'bn' ? 'মেনু' : 'Menu' }}</h5>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}"><i class="fas fa-home"></i> {{ app()->getLocale() === 'bn' ? 'হোম' : 'Home' }}</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="collapse" data-bs-target="#mobileAbout" aria-expanded="false">
                            <i class="fas fa-info-circle"></i> {{ app()->getLocale() === 'bn' ? 'আমাদের সম্পর্কে' : 'About Us' }}
                        </a>
                        <div class="collapse" id="mobileAbout">
                            <ul class="nav flex-column ms-3">
                                <li class="nav-item"><a class="nav-link" href="{{ route('history') }}">{{ app()->getLocale() === 'bn' ? 'প্রতিষ্ঠানের ইতিহাস' : 'Institution History' }}</a></li>
                                <li class="nav-item"><a class="nav-link" href="{{ route('governing-body') }}">{{ app()->getLocale() === 'bn' ? 'গভর্নিং বডি' : 'Governing Body' }}</a></li>
                                <li class="nav-item"><a class="nav-link" href="{{ route('teachers') }}">{{ app()->getLocale() === 'bn' ? 'শিক্ষক তথ্য' : 'Teachers Information' }}</a></li>
                                <li class="nav-item"><a class="nav-link" href="{{ route('staff') }}">{{ app()->getLocale() === 'bn' ? 'স্টাফ তথ্য' : 'Staff Information' }}</a></li>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="collapse" data-bs-target="#mobileAcademic" aria-expanded="false">
                            <i class="fas fa-book"></i> {{ app()->getLocale() === 'bn' ? 'একাডেমিক' : 'Academic' }}
                        </a>
                        <div class="collapse" id="mobileAcademic">
                            <ul class="nav flex-column ms-3">
                                <li class="nav-item"><a class="nav-link" href="{{ route('calendar-school') }}">{{ app()->getLocale() === 'bn' ? 'একাডেমিক ক্যালেন্ডার (স্কুল)' : 'Academic Calendar (School)' }}</a></li>
                                <li class="nav-item"><a class="nav-link" href="{{ route('academic-result-school') }}">{{ app()->getLocale() === 'bn' ? 'একাডেমিক রেজাল্ট (স্কুল)' : 'Academic Result (School)' }}</a></li>
                                <li class="nav-item"><a class="nav-link" href="{{ route('class-routine') }}">{{ app()->getLocale() === 'bn' ? 'ক্লাস রুটিন' : 'Class Routine' }}</a></li>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('notice') }}"><i class="fas fa-bell"></i> {{ app()->getLocale() === 'bn' ? 'নোটিশ বোর্ড' : 'Notice Board' }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('message-chairman') }}"><i class="fas fa-user-tie"></i> {{ app()->getLocale() === 'bn' ? 'পরিচালকের বার্তা' : "Chairman's Message" }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('career') }}"><i class="fas fa-briefcase"></i> {{ app()->getLocale() === 'bn' ? 'ক্যারিয়ার পোর্টাল' : 'Career Portal' }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('students') }}"><i class="fas fa-graduation-cap"></i> {{ app()->getLocale() === 'bn' ? 'শিক্ষার্থীর তথ্য' : 'Student Information' }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admission') }}"><i class="fas fa-user-graduate"></i> {{ app()->getLocale() === 'bn' ? 'অনলাইন ভর্তি' : 'Online Admission' }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('gallery') }}"><i class="fas fa-images"></i> {{ app()->getLocale() === 'bn' ? 'গ্যালারি' : 'Gallery' }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contact') }}"><i class="fas fa-phone"></i> {{ app()->getLocale() === 'bn' ? 'যোগাযোগ' : 'Contact' }}</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>