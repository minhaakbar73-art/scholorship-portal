<!DOCTYPE html>
<html>
<head>
<title>Saved Scholarships - ScholarHub</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h1>Saved Scholarships</h1>
    <p class="text-muted">Your favorite scholarship opportunities.</p>

    <div id="savedList" class="row g-3"></div>

    <a href="/scholarships" class="btn btn-primary mt-4">Explore Scholarships</a>
    <a href="/" class="btn btn-secondary mt-4">Home</a>
</div>

<script>
let saved = JSON.parse(localStorage.getItem('savedScholarships') || '[]');
let list = document.getElementById('savedList');

if (saved.length === 0) {
    list.innerHTML = '<p>No saved scholarships yet.</p>';
} else {
    saved.forEach(name => {
        list.innerHTML += `<div class="col-md-4"><div class="card p-3"><h5>${name}</h5></div></div>`;
    });
}
</script>
</body>
</html>