document.getElementById('ai-suggest-btn').addEventListener('click', function() {
    const prompt = document.getElementById('goal_description').value;
    
    axios.post('/ai/suggest-steps', {
        goal_description: prompt
    })
    .then(response => {
        const suggestions = response.data.suggestions;
        let html = '<div class="mt-3"><h5>Suggestions :</h5><ol class="list-group">';
        
        suggestions.forEach(suggestion => {
            html += `<li class="list-group-item">${suggestion}</li>`;
        });
        
        html += '</ol></div>';
        document.getElementById('suggestions-container').innerHTML = html;
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('suggestions-container').innerHTML = `
            <div class="alert alert-danger mt-3">
                Erreur: ${error.response?.data?.error || 'Problème de connexion'}
            </div>
        `;
    });
});