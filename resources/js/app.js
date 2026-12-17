// Goal creation with AI suggestions
document.addEventListener('DOMContentLoaded', function() {
    // AI Suggestions for goal creation
    const aiSuggestionBtn = document.getElementById('ai-suggestion-btn');
    const goalDescriptionInput = document.getElementById('goal_description');
    const suggestionsContainer = document.getElementById('ai-suggestions');
    
    if (aiSuggestionBtn) {
        aiSuggestionBtn.addEventListener('click', function() {
            const description = goalDescriptionInput.value.trim();
            
            if (!description) {
                alert('Veuillez entrer une description de votre objectif');
                return;
            }
            
            axios.post('/ai/suggest-steps', {
                goal_description: description
            })
            .then(response => {
                const suggestions = response.data.suggestions;
                let html = '<h6 class="mt-3">Suggestions d\'étapes:</h6><ul class="list-group">';
                
                suggestions.forEach(suggestion => {
                    html += `<li class="list-group-item">${suggestion}</li>`;
                });
                
                html += '</ul>';
                suggestionsContainer.innerHTML = html;
            })
            .catch(error => {
                console.error('Error getting AI suggestions:', error);
                suggestionsContainer.innerHTML = '<div class="alert alert-danger">Erreur lors de la récupération des suggestions</div>';
            });
        });
    }
    
    // Progress animation
    const progressBars = document.querySelectorAll('.progress-bar');
    progressBars.forEach(bar => {
        const width = bar.style.width;
        bar.style.width = '0';
        setTimeout(() => {
            bar.style.width = width;
        }, 100);
    });
});