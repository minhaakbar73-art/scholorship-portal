
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scholarship Portal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f9fc;
            color: #172554;
        }
        .navbar { background: white; }
        .navbar-brand { color: #1746a2; font-weight: bold; }
        .hero {
            background: linear-gradient(120deg,#123b83,#3478d4);
            color: white;
            padding: 90px 20px;
            text-align: center;
        }
        .hero h1 { font-size: 42px; font-weight: bold; }
        .search-box {
            max-width: 650px;
            margin: 30px auto 0;
        }
        .scholarship-card {
            border: 0;
            border-radius: 15px;
            padding: 20px;
            height: 100%;
            box-shadow: 0 5px 20px rgba(0,0,0,.06);
            transition: .3s;
        }
        .scholarship-card:hover { transform: translateY(-5px); }
        .tag {
            background: #e5efff;
            color: #1746a2;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
        }
        .btn-primary { background: #1746a2; }
        footer {
            background: #102b59;
            color: white;
            padding: 30px;
            text-align: center;
            margin-top: 60px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="/">ScholarHub</a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto align-items-center gap-3">
                <li><a class="nav-link" href="/">Home</a></li>
                <li><a class="nav-link" href="/scholarships">Scholarships</a></li>
                <li><a class="nav-link" href="/about">About</a></li>
                <li><a class="nav-link" href="/contact">Contact</a></li>
                <li><a class="nav-link" href="/saved">Saved</a></li>
                <li><a class="nav-link" href="/admin">Admin</a></li>
                <li><a class="btn btn-outline-primary" href="/login">Login</a></li>
                <li><a class="btn btn-primary text-white" href="/register">Register</a></li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container">
        <h1>Find Your Future With Scholarships</h1>
        <p class="mt-3">Explore educational opportunities and make your dreams possible.</p>

        <div class="search-box">
            <div class="input-group">
                <input type="text" id="search" class="form-control form-control-lg"
                    placeholder="Search scholarships...">
                <button class="btn btn-warning" onclick="searchScholarships()">Search</button>
            </div>
        </div>
    </div>
</section>

<section class="container py-5" id="scholarships">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Explore Scholarships</h2>
        <p class="text-muted">Discover opportunities for your education.</p>
    </div>

    <div class="row g-4" id="cards">

        <div class="col-md-4 scholarship">
            <div class="card scholarship-card">
                <span class="tag">International</span>
                <h4 class="mt-3">Fulbright Scholarship</h4>
                <p class="text-muted">Higher education opportunities for Pakistani students.</p>
                <p><b>Level:</b> Masters / PhD</p>
                <p><b>Funding:</b> Fully Funded</p>
                <p><b>Deadline:</b> Check Official Website</p>
                <a href="https://www.usefp.org/" target="_blank" class="btn btn-primary">View Details</a>
            </div>
        </div>

        <div class="col-md-4 scholarship">
            <div class="card scholarship-card">
                <span class="tag">International</span>
                <h4 class="mt-3">Chevening Scholarship</h4>
                <p class="text-muted">Study for a master's degree in the United Kingdom.</p>
                <p><b>Level:</b> Masters</p>
                <p><b>Funding:</b> Fully Funded</p>
                <p><b>Deadline:</b> Check Official Website</p>
                <a href="https://www.chevening.org/" target="_blank" class="btn btn-primary">View Details</a>
            </div>
        </div>

        <div class="col-md-4 scholarship">
            <div class="card scholarship-card">
                <span class="tag">Pakistan</span>
                <h4 class="mt-3">HEC Scholarships</h4>
                <p class="text-muted">Educational funding opportunities for Pakistani students.</p>
                <p><b>Level:</b> Multiple Levels</p>
                <p><b>Funding:</b> Varies</p>
                <p><b>Deadline:</b> Check Official Website</p>
                <a href="https://www.hec.gov.pk/" target="_blank" class="btn btn-primary">View Details</a>
            </div>
        </div>

    </div>
</section>

<section class="container py-5 text-center" id="about">
    <h2 class="fw-bold">About ScholarHub</h2>
    <p class="text-muted mt-3">
        ScholarHub is a centralized platform designed to help students
        discover scholarships, explore educational opportunities and
        plan their academic future.
    </p>
</section>

<section class="container py-4 text-center" id="contact">
    <h2 class="fw-bold">Contact Us</h2>
    <p class="text-muted">Have questions? Get in touch with our team.</p>
    <a href="mailto:info@scholarhub.com" class="btn btn-primary">Email Us</a>
</section>

<footer>
    <h5>ScholarHub</h5>
    <p>Making Educational Opportunities Accessible to Everyone.</p>
    <small>© 2026 Scholarship & Educational Opportunities Portal</small>
</footer>

<script>
function searchScholarships() {
    let value = document.getElementById('search').value.toLowerCase();
    document.querySelectorAll('.scholarship').forEach(card => {
        card.style.display = card.innerText.toLowerCase().includes(value)
            ? '' : 'none';
    });
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
