<?php
// public/js/map.js
class GoalMap {
  constructor() {
    this.map = L.map('goalMap').setView([46.2276, 2.2137], 5); // France center
    this.markers = [];
    this.initMap();
  }

  initMap() {
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(this.map);

    this.fetchGoalLocations();
  }

  async fetchGoalLocations() {
    try {
      const response = await axios.get('/api/goals/locations');
      this.addMarkers(response.data);
    } catch (error) {
      console.error('Error fetching goal locations:', error);
    }
  }

  addMarkers(goals) {
    this.markers.forEach(marker => this.map.removeLayer(marker));
    this.markers = [];

    goals.forEach(goal => {
      const marker = L.marker([goal.lat, goal.lng])
        .addTo(this.map)
        .bindPopup(`
          <h5>${goal.title}</h5>
          <p>${goal.description}</p>
          <p>Progrès: ${goal.progress}%</p>
          <a href="/goals/${goal.id}" class="btn btn-sm btn-primary">Voir</a>
        `);
      this.markers.push(marker);
    });

    if (this.markers.length > 0) {
      this.map.fitBounds(L.featureGroup(this.markers).getBounds());
    }
  }
}

if (document.getElementById('goalMap')) {
  new GoalMap();
}
?>