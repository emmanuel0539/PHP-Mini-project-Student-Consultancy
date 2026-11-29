<!-- header section start here -->
<header class="header-section gl-premium-header">

    <style>
        .gl-premium-header {
            position: sticky;
            top: 0;
            z-index: 9999;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(16px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
        }

        .gl-premium-header .header-top {
            background: linear-gradient(90deg, #002147, #123f75);
            color: #fff;
        }

        .gl-premium-header .header-top a,
        .gl-premium-header .header-top li,
        .gl-premium-header .header-top p {
            color: #fff !important;
        }

        .gl-premium-header .header-bottom {
            background: transparent;
        }

        .gl-premium-header .header-wrapper {
            min-height: 82px;
        }

        .gl-premium-header .header-logo {
            max-height: 64px;
            width: auto;
        }

        .gl-premium-header .menu ul li a {
            font-weight: 700;
            color: #002147;
            transition: .3s;
        }

        .gl-premium-header .menu ul li a:hover {
            color: #729a44;
        }

        .gl-premium-header .login,
        .gl-premium-header .signup {
            border-radius: 30px;
            padding: 11px 18px;
            font-weight: 700;
            transition: .3s;
            text-transform: uppercase;
            font-size: 13px;
        }

        .gl-premium-header .login {
            background: #eef5ff;
            color: #002147;
        }

        .gl-premium-header .signup {
            background: linear-gradient(135deg, #729a44, #8ab852);
            color: #fff;
            box-shadow: 0 8px 20px rgba(114,154,68,.28);
        }

        .gl-premium-header .login:hover,
        .gl-premium-header .signup:hover {
            transform: translateY(-2px);
        }

        @media (max-width: 991px) {
            .gl-premium-header .header-top {
                display: none;
            }

            .gl-premium-header .header-wrapper {
                min-height: 72px;
            }

            .gl-premium-header .header-logo {
                max-height: 56px;
            }

            .gl-premium-header > .menu {
                background: #fff;
                box-shadow: 0 12px 30px rgba(0,0,0,0.08);
            }

            .gl-premium-header > .menu ul li a {
                color: #002147;
                font-weight: 700;
            }
        }
    </style>

    <div class="header-top">
        <div class="container">
            <div class="header-top-area">
                <ul class="lab-ul left">
                    @if(isset(socialHandles()->phone))
                        <li>
                            <a href="tel:{{ socialHandles()->phone }}">
                                <i class="icofont-ui-call"></i> <span>{{ socialHandles()->phone }}</span>
                            </a>
                        </li>
                    @endif

                    @if(isset(socialHandles()->address))
                        <li>
                            <i class="icofont-location-pin"></i> {{ socialHandles()->address ?? '#' }}
                        </li>
                    @endif
                </ul>

                <ul class="lab-ul social-icons d-flex align-items-center">
                    <li><p>Find us on : </p></li>

                    @if(isset(socialHandles()->facebook))
                        <li>
                            <a href="{{ socialHandles()->facebook ?? '#' }}" target="_blank" class="fb">
                                <i class="icofont-facebook"></i>
                            </a>
                        </li>
                    @endif

                    @if(isset(socialHandles()->twitter))
                        <li>
                            <a href="{{ socialHandles()->twitter ?? '#' }}" target="_blank">
                                <i class="icofont-linkedin"></i>
                            </a>
                        </li>
                    @endif

                    @if(isset(socialHandles()->instagram))
                        <li>
                            <a href="{{ socialHandles()->instagram ?? '#' }}" target="_blank">
                                <i class="icofont-instagram"></i>
                            </a>
                        </li>
                    @endif

                    @if(isset(socialHandles()->whatsapp))
                        <li>
                            <a href="https://wa.me/{{ socialHandles()->whatsapp ?? '#' }}" target="_blank">
                                <i class="icofont-whatsapp"></i>
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>

    <div class="header-bottom">
        <div class="container">
            <div class="header-wrapper">

                <div class="logo">
                    <a href="{{ web_url() }}">
                        <img class="header-logo" src="{{ header_logo() ?? '' }}" alt="GlobalPath Logo">
                    </a>
                </div>

                <div class="menu-area">
                    <div class="menu">
                        <ul class="lab-ul">
                            <li><a href="{{ web_url() }}">Home</a></li>
                            <li><a href="{{ web_url('all-scholarship') }}">Scholarship</a></li>
                            <li><a href="{{ web_url('about') }}">About</a></li>
                            <li><a href="{{ web_url('contact') }}">Contact</a></li>
                        </ul>
                    </div>

                    <a href="{{ agent_url() }}" class="login">
                        <i class="icofont-user"></i> <span>Agent Log In</span>
                    </a>

                    <a href="{{ student_url('') }}" class="signup">
                        <i class="icofont-users"></i> <span>Student Log In</span>
                    </a>

                    <div class="header-bar d-lg-none">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>

                    <div class="ellepsis-bar d-lg-none">
                        <i class="icofont-info-square"></i>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="menu d-lg-none">
        <ul class="lab-ul">
            <li><a href="{{ web_url() }}">Home</a></li>
            <li><a href="{{ web_url('all-scholarship') }}">Scholarship</a></li>
            <li><a href="{{ web_url('about') }}">About</a></li>
            <li><a href="{{ web_url('contact') }}">Contact</a></li>
            <li><a href="{{ agent_url() }}">Agent Login</a></li>
            <li><a href="{{ student_url('') }}">Student Login</a></li>
        </ul>
    </div>

</header>
<!-- header section ending here -->
