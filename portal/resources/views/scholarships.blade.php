
<!DOCTYPE html>
<html>
<head>
    <title>Scholarships - ScholarHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h1 class="text-center mb-4">Available Scholarships</h1>
    <input type="text" id="search" class="form-control mb-4" placeholder="Search scholarships...">

    <div class="row" id="scholarships">

        <div class="col-md-4 mb-3">
            <div class="card p-3 h-100">
                <h4>Fulbright Scholarship</h4>
                <p>International | Masters</p>
                <a href="#" class="btn btn-primary mb-2">View Details</a>
                <button class="btn btn-outline-success save-btn" data-name="Fulbright Scholarship">
                    Save Scholarship
                </button>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card p-3 h-100">
                <h4>Chevening Scholarship</h4>
                <p>UK | Masters</p>
                <a href="#" class="btn btn-primary mb-2">View Details</a>
                <button class="btn btn-outline-success save-btn" data-name="Chevening Scholarship">
                    Save Scholarship
                </button>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card p-3 h-100">
                <h4>HEC Scholarship</h4>
                <p>Pakistan | Undergraduate</p>
                <a href="#" class="btn btn-primary mb-2">View Details</a>
                <button class="btn btn-outline-success save-btn" data-name="HEC Scholarship">
                    Save Scholarship
                </button>
            </div>
        </div>

    </div>

    <a href="/saved" class="btn btn-success mt-3">View Saved Scholarships</a>
    <a href="/" class="btn btn-secondary mt-3">Back Home</a>
</div>

<script>
document.getElementById('search').addEventListener('input', function() {
    let value = this.value.toLowerCase();

    document.querySelectorAll('#scholarships .col-md-4').forEach(card => {
        card.style.display = card.innerText.toLowerCase().includes(value) ? '' : 'none';
    });
});

document.querySelectorAll('.save-btn').forEach(button => {
    button.addEventListener('click', function() {
        let name = this.dataset.name;

        let saved = JSON.parse(localStorage.getItem('savedScholarships')) || [];

        if (!saved.includes(name)) {
            saved.push(name);
            localStorage.setItem('savedScholarships', JSON.stringify(saved));
            this.innerText = 'Saved ✓';
            alert('Scholarship saved successfully!');
        } else {
            alert('Already saved!');
        }
    });
});
</script>
</body>
</html>
