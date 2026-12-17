<?php
// public/js/ai-suggestions.js
class AISuggestion {
  static async getSuggestions(goalDescription) {
    try {
      const response = await axios.post('/api/ai/suggestions', {
        prompt: `Je veux ${goalDescription}. Peux-tu me suggérer 3-5 étapes pour y parvenir?`
      });
      return response.data.suggestions;
    } catch (error) {
      console.error('Error getting AI suggestions:', error);
      return [];
    }
  }

  static renderSuggestions(suggestions, containerId) {
    const container = document.getElementById(containerId);
    container.innerHTML = suggestions.map(s => `
      <div class="form-check mb-2">
        <input class="form-check-input" type="checkbox" id="suggestion-${s.id}">
        <label class="form-check-label" for="suggestion-${s.id}">
          ${s.text}
        </label>
      </div>
    `).join('');
  }
}
?>