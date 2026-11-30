document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("classSearch");
    const classContainer = document.querySelector(".row.g-4");

    if (searchInput && classContainer) {
        searchInput.addEventListener("input", function () {
            const query = this.value;

            fetch(`../api/search_classes.php?q=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(data => {
                    classContainer.innerHTML = "";

                    if (data.length === 0) {
                        classContainer.innerHTML = `<div class="col-md-12 text-center"><p>No classes found.</p></div>`;
                        return;
                    }

                    data.forEach(cls => {
                        let img = cls.image_url;
                        if (!img.startsWith('http')) img = '../' + img;

                        classContainer.innerHTML += `
                            <div class="col-md-4 mb-4">
                                <div class="card h-100 d-flex flex-column">
                                    <img src="${img}" class="card-img-top" alt="${cls.title}" style="height: 200px; object-fit: cover;">
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title">${cls.title}</h5>
                                        <p class="text-muted mb-2">Category: ${cls.category}</p>
                                        <p class="mb-1"><strong>Schedule:</strong> ${cls.schedule}</p>
                                        <p><strong>Seats:</strong> ${cls.seats}</p>
                                        <a href="classes.php" class="btn btn-accent mt-auto">View Details</a>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                })
                .catch(err => console.error("Error fetching data:", err));
        });
    }
});

/* Prevent double submissions (ignoring cancel/delete buttons) */
document.querySelectorAll('form').forEach(function(form) {
  form.addEventListener('submit', function() {
    const submitBtn = this.querySelector('button[type="submit"]');
    const actionInput = this.querySelector('input[name="action"]');
    
    const isCancelOrDelete = actionInput && (actionInput.value.includes('delete') || actionInput.value.includes('cancel'));

    if (submitBtn && !isCancelOrDelete) {
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...';
    }
  });
});