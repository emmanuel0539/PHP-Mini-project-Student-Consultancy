<!-- PREMIUM FOOTER START -->
<div class="gl-footer-area">

<style>

.gl-footer-area{
    background:#050b14;
    overflow:hidden;
    position:relative;
}

/* =========================
   NEWSLETTER
========================= */

.gl-newsletter-wrapper{
    padding-top:70px;
}

.gl-newsletter-box{
    background:#ffffff;
    border-radius:30px;
    padding:60px;
    border-bottom:5px solid #ff7a00;
    box-shadow:0 20px 60px rgba(0,0,0,0.18);
}

.gl-newsletter-flex{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:40px;
    flex-wrap:wrap;
}

.gl-newsletter-left h2{
    font-size:52px;
    line-height:1.2;
    font-weight:800;
    color:#111827;
    margin-bottom:18px;
    max-width:650px;
}

.gl-newsletter-left p{
    color:#64748b;
    font-size:18px;
}

.gl-newsletter-form form{
    display:flex;
    gap:14px;
    align-items:center;
}

.gl-newsletter-input{
    width:350px;
    height:64px;
    border-radius:14px;
    border:1px solid #e5e7eb;
    padding:0 20px;
    font-size:16px;
    outline:none;
}

.gl-newsletter-btn{
    height:64px;
    border:none;
    border-radius:14px;
    background:#ff7a00;
    color:#ffffff;
    font-weight:700;
    padding:0 32px;
    transition:.3s;
}

.gl-newsletter-btn:hover{
    transform:translateY(-2px);
}

/* =========================
   MAIN FOOTER
========================= */

.gl-footer-main{
    padding:80px 0 60px;
    background:#050b14;
}

.gl-footer-brand h2{
    font-size:58px;
    font-weight:900;
    margin-bottom:25px;
    color:#ffffff !important;
}

.gl-footer-brand h2 span{
    color:#ff7a00;
}

.gl-footer-brand p{
    color:#ffffff !important;
    line-height:2;
    font-size:17px;
}

.gl-footer-highlight{
    color:#ff7a00 !important;
    font-weight:700;
    margin-top:20px;
}

.gl-footer-whatsapp{
    display:inline-flex;
    align-items:center;
    gap:10px;
    background:#ff7a00;
    color:#ffffff !important;
    padding:16px 26px;
    border-radius:14px;
    font-weight:700;
    margin-top:25px;
    text-decoration:none;
    transition:.3s;
}

.gl-footer-whatsapp:hover{
    transform:translateY(-2px);
    color:#ffffff !important;
}

/* =========================
   COLUMNS
========================= */

.gl-footer-column{
    border-left:1px solid rgba(255,255,255,0.08);
    padding-left:35px;
    height:100%;
}

.gl-footer-column h4{
    color:#ffffff !important;
    font-size:32px;
    font-weight:800;
    margin-bottom:35px;
    position:relative;
}

.gl-footer-column h4::after{
    content:"";
    position:absolute;
    left:0;
    bottom:-12px;
    width:45px;
    height:4px;
    background:#ff7a00;
    border-radius:20px;
}

.gl-footer-column ul{
    list-style:none;
    padding:0;
    margin:0;
}

.gl-footer-column ul li{
    margin-bottom:18px;
    color:#ffffff !important;
    font-size:18px;
}

.gl-footer-column ul li a{
    color:#ffffff !important;
    text-decoration:none;
    transition:.3s;
}

.gl-footer-column ul li a:hover{
    color:#ff7a00 !important;
    padding-left:5px;
}

/* =========================
   CONTACT
========================= */

.gl-contact-list li{
    display:flex;
    align-items:flex-start;
    gap:12px;
}

.gl-contact-list i{
    color:#ff7a00 !important;
    margin-top:4px;
}

.gl-footer-btn{
    display:inline-flex;
    align-items:center;
    gap:10px;
    background:#ff7a00;
    color:#ffffff !important;
    padding:16px 26px;
    border-radius:14px;
    font-weight:700;
    margin-top:25px;
    text-decoration:none;
}

/* =========================
   BOTTOM
========================= */

.gl-footer-bottom{
    border-top:1px solid rgba(255,255,255,0.08);
    padding:28px 0;
    background:#020817;
}

.gl-footer-bottom-flex{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:20px;
    flex-wrap:wrap;
}

.gl-footer-bottom p{
    margin:0;
    color:#ffffff !important;
}

.gl-footer-bottom p a{
    color:#ff7a00 !important;
    font-weight:700;
}

.gl-footer-social{
    display:flex;
    align-items:center;
    gap:14px;
}

.gl-footer-social span{
    color:#ffffff !important;
}

.gl-footer-social a{
    width:48px;
    height:48px;
    border-radius:50%;
    border:1px solid rgba(255,122,0,0.3);
    display:flex;
    align-items:center;
    justify-content:center;
    color:#ff7a00 !important;
    font-size:18px;
    transition:.3s;
}

.gl-footer-social a:hover{
    background:#ff7a00;
    color:#ffffff !important;
}

/* =========================
   MOBILE
========================= */

@media(max-width:991px){

    .gl-newsletter-box{
        padding:35px 25px;
    }

    .gl-newsletter-left h2{
        font-size:34px;
    }

    .gl-footer-column{
        border-left:none;
        padding-left:0;
        margin-top:45px;
    }

}

@media(max-width:768px){

    .gl-newsletter-form form{
        display:block;
    }

    .gl-newsletter-input{
        width:100%;
        margin-bottom:14px;
    }

    .gl-newsletter-btn{
        width:100%;
    }

    .gl-footer-brand h2{
        font-size:44px;
    }

    .gl-footer-bottom-flex{
        justify-content:center;
        text-align:center;
    }

}

</style>

<!-- NEWSLETTER -->
<div class="container gl-newsletter-wrapper">

    <div class="gl-newsletter-box">

        <div class="gl-newsletter-flex">

            <div class="gl-newsletter-left">

                <h2>
                    Want Study Abroad Updates and Scholarship Alerts?
                </h2>

                <p>
                    Subscribe now and never miss important updates,
                    deadlines and opportunities.
                </p>

            </div>

            <div class="gl-newsletter-form">

                <form action="{{ route('subscribe.store') }}" method="POST">
                    @csrf

                    <input
                        type="email"
                        name="email"
                        class="gl-newsletter-input"
                        placeholder="Enter your email address"
                        required
                    >

                    <button type="submit" class="gl-newsletter-btn">
                        Subscribe Now
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<!-- FOOTER MAIN -->
<div class="gl-footer-main">

    <div class="container">

        <div class="row g-5">

            <!-- BRAND -->
            <div class="col-lg-4">

                <div class="gl-footer-brand">

                    <h2>
                        <span>GL</span>scholars
                    </h2>

                    <p>
                        GlobalPath helps students secure admissions
                        and scholarships in top countries.
                        We provide end-to-end support from
                        application to arrival.
                    </p>

                    <div class="gl-footer-highlight">
                        Your global education partner.
                    </div>

                    @if(isset(socialHandles()->whatsapp))
                    <a
                        href="https://wa.me/{{ socialHandles()->whatsapp }}"
                        target="_blank"
                        class="gl-footer-whatsapp"
                    >
                        <i class="icofont-whatsapp"></i>
                        Chat on WhatsApp
                    </a>
                    @endif

                </div>

            </div>

            <!-- QUICK LINKS -->
            <div class="col-lg-2 col-md-6">

                <div class="gl-footer-column">

                    <h4>Quick Links</h4>

                    <ul>
                        <li><a href="{{ web_url() }}">Home</a></li>
                        <li><a href="{{ web_url('all-scholarship') }}">Scholarships</a></li>
                        <li><a href="{{ web_url('about') }}">About Us</a></li>
                        <li><a href="{{ web_url('contact') }}">Contact Us</a></li>
                        <li><a href="{{ agent_url() }}">Agent Login</a></li>
                        <li><a href="{{ student_url('') }}">Student Login</a></li>
                    </ul>

                </div>

            </div>

            <!-- DESTINATIONS -->
            <div class="col-lg-3 col-md-6">

                <div class="gl-footer-column">

                    <h4>Study Destinations</h4>

                    @php
                    $footer_destinations = \App\Models\Destination::where('status', 1)->latest()->limit(6)->get();
                    @endphp

                <ul>
                    @if(count($footer_destinations) > 0)
                        @foreach($footer_destinations as $destination)
                            <li>🌍 {{ $destination->title }}</li>
                        @endforeach
                    @else
                        <li>No destinations uploaded yet.</li>
                    @endif
                </ul>

                </div>

            </div>

            <!-- CONTACT -->
            <div class="col-lg-3 col-md-6">

                <div class="gl-footer-column">

                    <h4>Contact Info</h4>

                    <ul class="gl-contact-list">

                        <li>
                            <i class="icofont-location-pin"></i>
                            Lagos, Nigeria
                        </li>

                        <li>
                            <i class="icofont-location-pin"></i>
                            Rajkot, Gujarat, India
                        </li>

                        <li>
                            <i class="icofont-phone"></i>
                            +91 96246 49935
                        </li>

                        <li>
                            <i class="icofont-email"></i>
                            globalinkscholars@gmail.com
                        </li>

                        <li>
                            <i class="icofont-clock-time"></i>
                            Mon - Sat: 9AM - 7PM IST
                        </li>

                    </ul>

                    <a href="{{ web_url('contact') }}" class="gl-footer-btn">
                        Book Free Consultation
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- FOOTER BOTTOM -->
<div class="gl-footer-bottom">

    <div class="container">

        <div class="gl-footer-bottom-flex">

            <p>
                © <span id="year"></span>
                <a href="{{ web_url() }}">GlobalPath</a>.
                All Rights Reserved. Designed by GlobalPath Team.
            </p>

            <div class="gl-footer-social">

                <span>Follow Us:</span>

                @if(isset(socialHandles()->facebook))
                <a href="{{ socialHandles()->facebook }}" target="_blank">
                    <i class="icofont-facebook"></i>
                </a>
                @endif

                @if(isset(socialHandles()->instagram))
                <a href="{{ socialHandles()->instagram }}" target="_blank">
                    <i class="icofont-instagram"></i>
                </a>
                @endif

                @if(isset(socialHandles()->twitter))
                <a href="{{ socialHandles()->twitter }}" target="_blank">
                    <i class="icofont-linkedin"></i>
                </a>
                @endif

                @if(isset(socialHandles()->whatsapp))
                <a href="https://wa.me/{{ socialHandles()->whatsapp }}" target="_blank">
                    <i class="icofont-whatsapp"></i>
                </a>
                @endif

            </div>

        </div>

    </div>

</div>

<script>
document.getElementById("year").textContent = new Date().getFullYear();
</script>

</div>
<!-- PREMIUM FOOTER END -->
