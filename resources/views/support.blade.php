<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Multi-Tenant App') }} - Support Documentation</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles / Scripts -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light">
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
            <div class="container">
                <a class="navbar-brand" href="#">Multi-Tenant App</a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navMenu">
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="/docs">Docs</a></li>
                        <li class="nav-item active"><a class="nav-link" href="/support">Support</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <header class="container mt-5">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-6">Support & Help Center</h1>
                    <p class="text-muted">Get help, find documentation, contact our support team, or report issues.</p>
                </div>
                <div class="col-md-4 text-md-right">
                    <a href="mailto:taufikkhatik23@gmail.com" class="btn btn-outline-primary">Contact Us</a>
                </div>
            </div>
        </header>

        <main class="container my-4">
            <div class="row">
                <div class="col-lg-7">
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title">Frequently Asked Questions</h5>
                            <div id="faq">
                                <div class="mb-3">
                                    <strong>How do I create a tenant?</strong>
                                    <p class="mb-0 text-muted small">Follow the steps in the Documentation -> Multi-Tenancy section. Include tenant name, domain and database config.</p>
                                </div>
                                <div class="mb-3">
                                    <strong>Can I use this in production?</strong>
                                    <p class="mb-0 text-muted small">Yes, but make sure to configure your web server to handle subdomains correctly and secure your tenant databases.</p>
                                </div>
                                <a href="/docs#faq" class="small">View all FAQs</a>
                            </div>
                        </div>
                    </div>
                </div>

                <aside class="col-lg-5">
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title">Support Channels</h5>
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2"><strong>Email:</strong> <a href="mailto:taufikkhatik23@gmail.com">taufikkhatik23@gmail.com</a></li>
                                <li class="mb-2"><strong>Phone:</strong> <a href="tel:+91 xxx-xxx-xxxx">+91 xxx-xxx-xxxx</a></li>
                                <li class="mb-2"><strong>Live Chat:</strong> <span class="text-muted">Available 9am–6pm (Mon–Fri)</span></li>
                                <li class="mb-2"><strong>Docs:</strong> <a href="/docs">Complete Documentation</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="card mb-4">
                        <div class="card-body">
                            <h6 class="card-title">Report a Security Issue</h6>
                            <p class="small text-muted mb-2">If you found a security vulnerability, please email <a href="mailto:taufikkhatik23@gmail.com">taufikkhatik23@gmail.com</a> with details. We appreciate responsible disclosure.</p>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title">Developer</h6>
                            <p class="mb-1"><strong>Taufik Khatik</strong></p>
                            <p class="mb-1 small"><a href="https://taufikkhatik.netlify.app" target="_blank" rel="noopener">Portfolio</a> • <a href="https://github.com/taufik-khatik" target="_blank" rel="noopener">GitHub</a></p>
                            <p class="small text-muted mb-0">Based in India • Response: business hours</p>
                        </div>
                    </div>
                </aside>
            </div>
        </main>

        <footer class="bg-white border-top py-3">
            <div class="container d-flex justify-content-between small text-muted">
                <div>© {{ date('Y') }} Laravel Multi-Tenant App</div>
                <div>Support hours: Mon–Fri 9:00–18:00</div>
                <div>Developed by <a href="https://taufikkhatik.netlify.app" target="_blank" rel="noopener">Taufik Khatik</a></div>
            </div>
        </footer>

        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
