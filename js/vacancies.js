document.addEventListener('DOMContentLoaded', function() {
    loadVacancies();
});

function loadVacancies() {
    fetch('php/get_vacancies.php')
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('vacanciesContainer');
            
            if (data.success && data.vacancies.length > 0) {
                container.innerHTML = '';
                
                data.vacancies.forEach(vacancy => {
                    const card = createVacancyCard(vacancy);
                    container.appendChild(card);
                });
            } else {
                container.innerHTML = '<div class="no-vacancies"><h3>No vacancies available at the moment.</h3><p>Please check back later.</p></div>';
            }
        })
        .catch(error => {
            console.error('Error loading vacancies:', error);
            document.getElementById('vacanciesContainer').innerHTML = '<div class="loading">Error loading vacancies. Please try again later.</div>';
        });
}

function createVacancyCard(vacancy) {
    const card = document.createElement('div');
    card.className = 'vacancy-card';
    
    const date = new Date(vacancy.created_at);
    const formattedDate = date.toLocaleDateString('en-IN', { 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
    });
    
    card.innerHTML = `
        <h3>${vacancy.school_name}</h3>
        <div class="vacancy-info">
            <strong>Subject:</strong> <span>${vacancy.subject}</span>
        </div>
        <div class="vacancy-info">
            <strong>Grade Level:</strong> <span>${vacancy.grade_level}</span>
        </div>
        <div class="vacancy-info">
            <strong>Teachers Needed:</strong> <span>${vacancy.num_teachers}</span>
        </div>
        <div class="vacancy-info">
            <strong>Location:</strong> <span>${vacancy.city}, ${vacancy.state}</span>
        </div>
        <div class="vacancy-info">
            <strong>Contact:</strong> <span>${vacancy.contact_person}</span>
        </div>
        <div class="vacancy-info">
            <strong>Email:</strong> <span>${vacancy.contact_email}</span>
        </div>
        <div class="vacancy-info">
            <strong>Phone:</strong> <span>${vacancy.contact_phone}</span>
        </div>
        ${vacancy.additional_info ? `<div class="vacancy-info"><strong>Additional Info:</strong> <span>${vacancy.additional_info}</span></div>` : ''}
        <div class="vacancy-footer">
            <div class="vacancy-date">Posted on ${formattedDate}</div>
        </div>
    `;
    
    return card;
}