<?php
// public/js/goals.js
class GoalManager {
  constructor() {
    this.goals = [];
    this.init();
  }

  async init() {
    await this.fetchGoals();
    this.renderGoals();
    this.setupEventListeners();
  }

  async fetchGoals() {
    try {
      const response = await axios.get('/api/goals');
      this.goals = response.data;
    } catch (error) {
      console.error('Error fetching goals:', error);
    }
  }

  renderGoals() {
    const container = document.getElementById('goalsList');
    container.innerHTML = this.goals.map(goal => `
      <div class="goal-card mb-3 p-3 border rounded" data-id="${goal.id}">
        <div class="d-flex justify-content-between">
          <h5>${goal.title}</h5>
          <span class="badge ${this.getProgressClass(goal.progress)}">
            ${goal.progress}%
          </span>
        </div>
        <p class="text-muted">${goal.description}</p>
        <div class="progress mb-2">
          <div class="progress-bar ${this.getProgressClass(goal.progress)}" 
               role="progressbar" 
               style="width: ${goal.progress}%"></div>
        </div>
        <div class="d-flex justify-content-between">
          <small>${goal.deadline}</small>
          <button class="btn btn-sm btn-outline-primary view-details">Détails</button>
        </div>
      </div>
    `).join('');
  }

  getProgressClass(progress) {
    if (progress < 30) return 'bg-danger';
    if (progress < 70) return 'bg-warning';
    return 'bg-success';
  }

  setupEventListeners() {
    document.getElementById('newGoalBtn').addEventListener('click', () => {
      this.showGoalForm();
    });

    document.querySelectorAll('.view-details').forEach(btn => {
      btn.addEventListener('click', (e) => {
        const goalId = e.target.closest('.goal-card').dataset.id;
        this.showGoalDetails(goalId);
      });
    });
  }

  showGoalForm() {
    // Implement modal for new goal
  }

  showGoalDetails(goalId) {
    // Implement goal details view
  }
}

new GoalManager();
?>